<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Servis — {{ $order->booking_code }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 p-4 sm:p-8 antialiased">
    <div class="max-w-3xl mx-auto">
        <div class="no-print mb-4 flex items-center justify-between">
            <a href="{{ route('dashboard.orders.show', $order) }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali ke Detail Order</a>
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                Cetak Nota / Simpan PDF
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 shadow-sm space-y-8">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between gap-6 border-b border-slate-200 pb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $setting->name }}</h1>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm">{{ $setting->address }}</p>
                    <p class="text-xs text-slate-500">WhatsApp: {{ $setting->whatsapp }}</p>
                </div>
                <div class="sm:text-right">
                    <span class="text-xs uppercase tracking-widest text-slate-400 font-semibold">Nota / Invoice Servis</span>
                    <p class="text-xl font-bold text-slate-900 mt-0.5">{{ $order->booking_code }}</p>
                    <p class="text-xs text-slate-500 mt-1">Tanggal: {{ $order->scheduled_date->translatedFormat('d F Y') }}</p>
                    <span class="inline-block mt-2 px-3 py-0.5 rounded-full text-xs font-bold {{ $order->payment_status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ strtoupper($order->payment_status_label) }}
                    </span>
                </div>
            </div>

            <!-- Customer & Vehicle Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[11px] uppercase tracking-wider font-bold text-slate-400 block mb-1">Pelanggan</span>
                    <p class="font-bold text-slate-900">{{ $order->customer->name }}</p>
                    <p class="text-slate-600 text-xs mt-0.5">{{ $order->customer->phone }}</p>
                    @if ($order->customer->address)
                        <p class="text-slate-500 text-xs mt-0.5">{{ $order->customer->address }}</p>
                    @endif
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[11px] uppercase tracking-wider font-bold text-slate-400 block mb-1">Kendaraan</span>
                    <p class="font-bold text-slate-900">{{ $order->vehicle->plate_number }}</p>
                    <p class="text-slate-600 text-xs mt-0.5">{{ $order->vehicle->full_name }}</p>
                    @if ($order->vehicle->mileage)
                        <p class="text-slate-500 text-xs mt-0.5">Kilometer: {{ number_format($order->vehicle->mileage, 0, ',', '.') }} km</p>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <div>
                <table class="w-full text-left text-sm">
                    <thead class="border-b-2 border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-3">Deskripsi Jasa / Suku Cadang</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3 text-center">Qty</th>
                            <th class="py-3 text-right">Harga</th>
                            <th class="py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($order->items as $item)
                            <tr>
                                <td class="py-3 font-medium text-slate-900">{{ $item->item_name }}</td>
                                <td class="py-3 text-xs text-slate-500">{{ ucfirst($item->type) }}</td>
                                <td class="py-3 text-center">{{ $item->qty }}</td>
                                <td class="py-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-3 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400 text-xs">Belum ada item tagihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="border-t border-slate-200 pt-5 flex flex-col sm:flex-row justify-between gap-6">
                <div class="text-xs text-slate-500 max-w-xs space-y-1">
                    <p class="font-semibold text-slate-700">Catatan Pemeriksaan:</p>
                    <p>{{ $order->inspection_notes ?: '-' }}</p>
                </div>

                <div class="w-full sm:w-64 space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Tagihan</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Total Dibayar</span>
                        <span class="font-semibold text-emerald-700">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-200 font-bold text-base">
                        <span>Sisa Tagihan</span>
                        <span>Rp {{ number_format($order->remaining_balance, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 text-center text-xs text-slate-400">
                Terima kasih atas kepercayaan Anda menyerahkan perawatan kendaraan kepada {{ $setting->name }}.
            </div>
        </div>
    </div>
</body>
</html>
