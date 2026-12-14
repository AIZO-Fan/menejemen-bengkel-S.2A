<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\Vehicle;
use App\Models\WorkshopSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $setting = WorkshopSetting::current();
        $services = Service::where('is_active', true)->orderBy('id')->get();
        $completedCount = ServiceOrder::whereIn('status', ['selesai', 'diambil'])->count();

        return view('public.home', compact('setting', 'services', 'completedCount'));
    }

    public function bookingForm(Request $request): View
    {
        $setting = WorkshopSetting::current();
        $services = Service::where('is_active', true)->orderBy('id')->get();
        $selectedServiceId = $request->query('service_id');

        return view('public.booking', compact('setting', 'services', 'selectedServiceId'));
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:120'],
            'plate_number' => ['required', 'string', 'max:20'],
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'min:1970', 'max:' . (date('Y') + 1)],
            'service_id' => ['nullable', 'exists:services,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'scheduled_time' => ['required', 'string', 'max:20'],
            'complaint' => ['required', 'string', 'max:1000'],
        ]);

        $customer = Customer::firstOrCreate(
            ['phone' => trim($validated['phone'])],
            [
                'name' => trim($validated['name']),
                'email' => $validated['email'] ?? null,
            ]
        );

        if ($customer->name !== trim($validated['name'])) {
            $customer->update(['name' => trim($validated['name'])]);
        }

        $plate = strtoupper(trim($validated['plate_number']));
        $vehicle = Vehicle::firstOrCreate(
            [
                'customer_id' => $customer->id,
                'plate_number' => $plate,
            ],
            [
                'brand' => trim($validated['brand']),
                'model' => trim($validated['model']),
                'year' => $validated['year'] ?? null,
            ]
        );

        $order = ServiceOrder::create([
            'booking_code' => ServiceOrder::generateBookingCode(),
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'service_id' => $validated['service_id'] ?? null,
            'source' => 'online',
            'scheduled_date' => $validated['scheduled_date'],
            'scheduled_time' => $validated['scheduled_time'],
            'complaint' => trim($validated['complaint']),
            'status' => 'menunggu',
        ]);

        return redirect()->route('public.booking.success', $order->booking_code);
    }

    public function bookingSuccess(string $bookingCode): View
    {
        $setting = WorkshopSetting::current();
        $order = ServiceOrder::with(['customer', 'vehicle', 'service'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return view('public.booking-success', compact('setting', 'order'));
    }

    public function track(Request $request): View
    {
        $setting = WorkshopSetting::current();
        $query = trim((string) $request->query('q', ''));
        $orders = collect();

        if ($query !== '') {
            $upperQuery = strtoupper($query);
            $orders = ServiceOrder::with(['customer', 'vehicle', 'service', 'items', 'payments'])
                ->where('booking_code', $upperQuery)
                ->orWhereHas('vehicle', function ($q) use ($upperQuery) {
                    $q->where('plate_number', 'like', "%{$upperQuery}%");
                })
                ->latest()
                ->get();
        }

        return view('public.track', compact('setting', 'query', 'orders'));
    }
}
