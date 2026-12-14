<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\Vehicle;
use App\Models\WorkshopSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = ServiceOrder::with(['customer', 'vehicle', 'service']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                    ->orWhereHas('vehicle', fn ($vq) => $vq->where('plate_number', 'like', "%{$search}%")->orWhere('model', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($source = $request->query('source')) {
            $query->where('source', $source);
        }

        if ($paymentStatus = $request->query('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->latest('scheduled_date')->latest('id')->paginate(12)->withQueryString();

        return view('dashboard.orders.index', compact('orders'));
    }

    public function create(): View
    {
        $customers = Customer::with('vehicles')->orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('dashboard.orders.create', compact('customers', 'services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $mode = $request->input('customer_mode', 'new');

        $rules = [
            'customer_mode' => ['required', 'in:existing,new'],
            'source' => ['required', 'in:online,whatsapp,telepon,walk_in'],
            'service_id' => ['nullable', 'exists:services,id'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_time' => ['nullable', 'string', 'max:20'],
            'complaint' => ['required', 'string', 'max:1500'],
            'estimated_cost' => ['nullable', 'integer', 'min:0'],
        ];

        if ($mode === 'existing') {
            $rules['existing_vehicle_id'] = ['required', 'exists:vehicles,id'];
        } else {
            $rules['name'] = ['required', 'string', 'max:120'];
            $rules['phone'] = ['required', 'string', 'max:25'];
            $rules['plate_number'] = ['required', 'string', 'max:20'];
            $rules['brand'] = ['required', 'string', 'max:60'];
            $rules['model'] = ['required', 'string', 'max:80'];
            $rules['year'] = ['nullable', 'integer', 'min:1970', 'max:' . (date('Y') + 1)];
        }

        $validated = $request->validate($rules);

        if ($mode === 'existing') {
            $vehicle = Vehicle::findOrFail($validated['existing_vehicle_id']);
            $customerId = $vehicle->customer_id;
            $vehicleId = $vehicle->id;
        } else {
            $customer = Customer::firstOrCreate(
                ['phone' => trim($validated['phone'])],
                ['name' => trim($validated['name'])]
            );
            $vehicle = Vehicle::firstOrCreate(
                [
                    'customer_id' => $customer->id,
                    'plate_number' => strtoupper(trim($validated['plate_number'])),
                ],
                [
                    'brand' => trim($validated['brand']),
                    'model' => trim($validated['model']),
                    'year' => $validated['year'] ?? null,
                ]
            );
            $customerId = $customer->id;
            $vehicleId = $vehicle->id;
        }

        $order = ServiceOrder::create([
            'booking_code' => ServiceOrder::generateBookingCode(),
            'customer_id' => $customerId,
            'vehicle_id' => $vehicleId,
            'service_id' => $validated['service_id'] ?? null,
            'source' => $validated['source'],
            'scheduled_date' => $validated['scheduled_date'],
            'scheduled_time' => $validated['scheduled_time'] ?? now()->format('H:i'),
            'complaint' => trim($validated['complaint']),
            'estimated_cost' => (int) ($validated['estimated_cost'] ?? 0),
            'status' => $validated['source'] === 'walk_in' ? 'diperiksa' : 'menunggu',
        ]);

        return redirect()->route('dashboard.orders.show', $order)
            ->with('success', "Order {$order->booking_code} berhasil dibuat.");
    }

    public function show(ServiceOrder $order): View
    {
        $order->load(['customer', 'vehicle', 'service', 'items', 'payments']);

        return view('dashboard.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, ServiceOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(ServiceOrder::STATUSES))],
        ]);

        $updates = ['status' => $validated['status']];
        if ($validated['status'] === 'dikerjakan' && !$order->started_at) {
            $updates['started_at'] = now();
        }
        if (in_array($validated['status'], ['selesai', 'diambil']) && !$order->completed_at) {
            $updates['completed_at'] = now();
        }

        $order->update($updates);

        return back()->with('success', 'Status pengerjaan berhasil diperbarui.');
    }

    public function updateInspection(Request $request, ServiceOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'inspection_notes' => ['nullable', 'string', 'max:2000'],
            'estimated_cost' => ['nullable', 'integer', 'min:0'],
            'mileage' => ['nullable', 'integer', 'min:0'],
        ]);

        $order->update([
            'inspection_notes' => $validated['inspection_notes'] ?? null,
            'estimated_cost' => (int) ($validated['estimated_cost'] ?? 0),
        ]);

        if (isset($validated['mileage']) && $validated['mileage'] !== null) {
            $order->vehicle->update(['mileage' => (int) $validated['mileage']]);
        }

        return back()->with('success', 'Hasil pemeriksaan & estimasi biaya berhasil disimpan.');
    }

    public function storeItem(Request $request, ServiceOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:jasa,sparepart'],
            'qty' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'integer', 'min:0'],
        ]);

        $order->items()->create($validated);

        return back()->with('success', 'Item pekerjaan / sparepart ditambahkan.');
    }

    public function destroyItem(ServiceOrder $order, ServiceOrderItem $item): RedirectResponse
    {
        if ($item->service_order_id !== $order->id) {
            abort(404);
        }

        $item->delete();

        return back()->with('success', 'Item berhasil dihapus.');
    }

    public function storePayment(Request $request, ServiceOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1000'],
            'payment_method' => ['required', 'in:' . implode(',', array_keys(Payment::METHODS))],
            'paid_at' => ['nullable', 'date'],
            'reference_number' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $order->payments()->create([
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'paid_at' => $validated['paid_at'] ?? now(),
            'reference_number' => $validated['reference_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function invoice(ServiceOrder $order): View
    {
        $order->load(['customer', 'vehicle', 'service', 'items', 'payments']);
        $setting = WorkshopSetting::current();

        return view('dashboard.orders.invoice', compact('order', 'setting'));
    }
}
