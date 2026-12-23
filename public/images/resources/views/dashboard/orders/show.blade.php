@extends('layouts.dashboard')

@section('page_title', 'Kelola Servis — ' . $order->booking_code)

@section('content')
<div class="space-y-6">
    <!-- Top Summary Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="font-display text-2xl font-bold text-slate-900">{{ $order->booking_code }}</h2>
                <x-status-badge type="status" :value="$order->status" />
                <x-status-badge type="source" :value="$order->source" />
                <x-status-badge type="payment" :value="$order->payment_status" />
            </div>
            <p class="text-sm text-slate-600 mt-1.5">
                <strong>{{ $order->customer->name }}</strong> ({{ $order->customer->phone }}) &bull;
                <span class="font-semibold text-slate-900">{{ $order->vehicle->plate_number }}</span> ({{ $order->vehicle->full_name }})
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('dashboard.orders.status', $order) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm font-semibold bg-slate-50">
                    @foreach (\App\Models\ServiceOrder::STATUSES as $k => $v)
                        <option value="{{ $k }}" {{ $order->status === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-sm font-bold cursor-pointer">Update Status</button>
            </form>

            <a href="{{ route('dashboard.orders.invoice', $order) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
                Cetak Nota / Invoice
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left 2 Columns: Inspection & Items -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Keluhan & Hasil Pemeriksaan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="font-display font-bold text-base text-slate-900">Pemeriksaan Mekanik &amp; Estimasi</h3>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    <span class="text-xs font-semibold uppercase text-slate-500 block">Keluhan Pelanggan:</span>
                    <p class="text-slate-800 mt-1">{{ $order->complaint }}</p>
                </div>

                <form action="{{ route('dashboard.orders.inspection', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Hasil Pemeriksaan</label>
                        <textarea name="inspection_notes" rows="3" placeholder="Catat temuan kerusakan, kondisi komponen, dan tindakan yang diperlukan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('inspection_notes', $order->inspection_notes) }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Estimasi Biaya Awal (Rp)</label>
                            <input type="number" name="estimated_cost" value="{{ old('estimated_cost', $order->estimated_cost) }}" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kilometer Kendaraan (km)</label>
                            <input type="number" name="mileage" value="{{ old('mileage', $order->vehicle->mileage) }}" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">Simpan Pemeriksaan</button>
                    </div>
                </form>
            </div>

            <!-- Rincian Jasa & Sparepart -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-base text-slate-900">Rincian Jasa &amp; Suku Cadang</h3>
                        <p class="text-xs text-slate-500">Tambahkan item perbaikan setelah pemeriksaan untuk menghitung total tagihan.</p>
                    </div>
                    <span class="font-display text-xl font-bold text-slate-900">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</span>
                </div>

                <!-- Add Item Form -->
                <form action="{{ route('dashboard.orders.items.store', $order) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    @csrf
                    <div class="sm:col-span-5">
                        <input type="text" name="item_name" placeholder="Nama Jasa / Sparepart" required class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <select name="type" class="w-full px-2.5 py-2 rounded-lg border border-slate-200 bg-white text-sm">
                            <option value="jasa">Jasa</option>
                            <option value="sparepart">Sparepart</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <input type="number" name="qty" value="1" min="1" placeholder="Qty" required class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm">
                    </div>
                    <div class="sm:col-span-3 flex gap-2">
                        <input type="number" name="unit_price" placeholder="Harga (Rp)" min="0" required class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm">
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm shrink-0 cursor-pointer">+</button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="py-2.5">Item</th>
                                <th class="py-2.5">Tipe</th>
                                <th class="py-2.5 text-center">Qty</th>
                                <th class="py-2.5 text-right">Harga Satuan</th>
                                <th class="py-2.5 text-right">Subtotal</th>
                                <th class="py-2.5 text-right"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($order->items as $item)
                                <tr>
                                    <td class="py-3 font-medium text-slate-900">{{ $item->item_name }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-0.5 rounded-md text-xs font-semibold {{ $item->type === 'jasa' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                            {{ ucfirst($item->type) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">{{ $item->qty }}</td>
                                    <td class="py-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right font-semibold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right">
                                        <form action="{{ route('dashboard.orders.items.destroy', [$order, $item]) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-semibold cursor-pointer">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-slate-400 text-xs">Belum ada item jasa atau sparepart yang ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Payments -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
                <h3 class="font-display font-bold text-base text-slate-900">Pembayaran</h3>

                <div class="p-4 rounded-xl bg-slate-900 text-white space-y-2 text-sm">
                    <div class="flex justify-between text-slate-300">
                        <span>Total Tagihan</span>
                        <span class="font-semibold text-white">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Sudah Dibayar</span>
                        <span class="font-semibold text-emerald-400">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-2 border-t border-white/15 flex justify-between font-bold text-base">
                        <span>Sisa Tagihan</span>
                        <span class="text-amber-400">Rp {{ number_format($order->remaining_balance, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form action="{{ route('dashboard.orders.payments.store', $order) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Bayar (Rp) *</label>
                        <input type="number" name="amount" value="{{ $order->remaining_balance > 0 ? $order->remaining_balance : '' }}" min="1000" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran *</label>
                        <select name="payment_method" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                            @foreach (\App\Models\Payment::METHODS as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. Referensi (Opsional)</label>
                        <input type="text" name="reference_number" placeholder="Contoh: TRF-88912" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan</label>
                        <input type="text" name="notes" placeholder="Pelunasan / DP" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm transition-colors cursor-pointer">
                        Catat Pembayaran
                    </button>
                </form>

                <!-- Payment History -->
                @if ($order->payments->count() > 0)
                    <div class="pt-4 border-t border-slate-200 space-y-2.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Riwayat Pembayaran</h4>
                        @foreach ($order->payments as $pay)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $pay->method_label }}</span>
                                    <span class="text-slate-500">{{ $pay->paid_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <span class="font-bold text-emerald-700 text-sm">Rp {{ number_format($pay->amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
