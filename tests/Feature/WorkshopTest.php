<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_correctly(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Apex Auto Garage');
        $this->get('/booking')->assertStatus(200)->assertSee('Booking Jadwal Servis');
        $this->get('/track')->assertStatus(200)->assertSee('Cek Status Servis Kendaraan');
    }

    public function test_customer_can_book_service_online_and_track_status(): void
    {
        $service = Service::first();

        $response = $this->post('/booking', [
            'name' => 'Rizky Ramadhan',
            'phone' => '081299887766',
            'email' => 'rizky@example.com',
            'plate_number' => 'B 9988 RZK',
            'brand' => 'Honda',
            'model' => 'HR-V',
            'year' => 2023,
            'service_id' => $service->id,
            'scheduled_date' => now()->addDay()->toDateString(),
            'scheduled_time' => '10:30',
            'complaint' => 'Servis berkala dan cek rem depan.',
        ]);

        $order = ServiceOrder::whereHas('vehicle', fn ($q) => $q->where('plate_number', 'B 9988 RZK'))->first();
        $this->assertNotNull($order);
        $this->assertEquals('online', $order->source);
        $this->assertEquals('menunggu', $order->status);

        $response->assertRedirect(route('public.booking.success', $order->booking_code));
        $this->get(route('public.booking.success', $order->booking_code))
            ->assertStatus(200)
            ->assertSee($order->booking_code);

        $this->get('/track?q=' . $order->booking_code)
            ->assertStatus(200)
            ->assertSee('B 9988 RZK')
            ->assertSee('Menunggu Antrean');
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/dashboard/orders')->assertRedirect('/login');
        $this->get('/dashboard/reports')->assertRedirect('/login');
    }

    public function test_owner_workflow_orders_items_payments_invoice_and_reports(): void
    {
        $owner = User::where('email', 'owner@apexgarage.id')->first();
        $this->actingAs($owner);

        $this->get('/dashboard')->assertStatus(200)->assertSee('Ringkasan Operasional Bengkel');

        // Create walk-in order
        $this->post('/dashboard/orders', [
            'customer_mode' => 'new',
            'source' => 'walk_in',
            'name' => 'Fajar Nugroho',
            'phone' => '081355443322',
            'plate_number' => 'B 4455 FJR',
            'brand' => 'Toyota',
            'model' => 'Fortuner',
            'year' => 2022,
            'scheduled_date' => now()->toDateString(),
            'scheduled_time' => '11:00',
            'complaint' => 'AC kurang dingin dan bunyi kaki-kaki.',
        ])->assertRedirect();

        $order = ServiceOrder::whereHas('vehicle', fn ($q) => $q->where('plate_number', 'B 4455 FJR'))->first();
        $this->assertNotNull($order);
        $this->assertEquals('walk_in', $order->source);
        $this->assertEquals('diperiksa', $order->status);

        // Update inspection
        $this->patch("/dashboard/orders/{$order->id}/inspection", [
            'inspection_notes' => 'Freon kurang dan bushing arm retak.',
            'estimated_cost' => 850000,
            'mileage' => 45000,
        ])->assertRedirect();

        // Add jasa & sparepart items
        $this->post("/dashboard/orders/{$order->id}/items", [
            'item_name' => 'Jasa Flushing AC',
            'type' => 'jasa',
            'qty' => 1,
            'unit_price' => 350000,
        ])->assertRedirect();

        $this->post("/dashboard/orders/{$order->id}/items", [
            'item_name' => 'Bushing Arm Original',
            'type' => 'sparepart',
            'qty' => 2,
            'unit_price' => 250000,
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(850000, $order->total_cost);
        $this->assertEquals('belum_bayar', $order->payment_status);

        // Record full payment
        $this->post("/dashboard/orders/{$order->id}/payments", [
            'amount' => 850000,
            'payment_method' => 'qris',
            'notes' => 'Lunas via QRIS',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(850000, $order->paid_amount);
        $this->assertEquals('lunas', $order->payment_status);

        // Update status to selesai
        $this->patch("/dashboard/orders/{$order->id}/status", [
            'status' => 'selesai',
        ])->assertRedirect();

        // Check invoice & all dashboard pages
        $this->get("/dashboard/orders/{$order->id}/invoice")->assertStatus(200)->assertSee($order->booking_code);
        $this->get('/dashboard/customers')->assertStatus(200)->assertSee('Fajar Nugroho');
        $this->get('/dashboard/vehicles')->assertStatus(200)->assertSee('B 4455 FJR');
        $this->get('/dashboard/services')->assertStatus(200);
        $this->get('/dashboard/settings')->assertStatus(200);

        // Reports
        $this->get('/dashboard/reports?period=harian')->assertStatus(200);
        $this->get('/dashboard/reports?period=mingguan')->assertStatus(200);
        $this->get('/dashboard/reports?period=bulanan')->assertStatus(200);
        $this->get('/dashboard/reports/export?period=bulanan')->assertStatus(200);
    }
}
