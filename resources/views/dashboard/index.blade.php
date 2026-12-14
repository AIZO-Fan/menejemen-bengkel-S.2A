@extends('layouts.dashboard')

@section('page_title', 'Ringkasan Operasional Bengkel')

@section('content')
<div class="space-y-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pendapatan Hari Ini</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">Rp</span>
            </div>
            <p class="font-display text-2xl font-bold text-slate-900 mt-3">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Pembayaran masuk hari ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Minggu Ini</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm font-bold">7H</span>
            </div>
            <p class="font-display text-2xl font-bold text-slate-900 mt-3">Rp {{ number_format($weekRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Akumulasi minggu berjalan</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Bulan Ini</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold">30H</span>
            </div>
            <p class="font-display text-2xl font-bold text-slate-900 mt-3">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">
                <a href="{{ route('dashboard.reports.index') }}" class="text-indigo-600 hover:underline font-medium">Lihat laporan lengkap &rarr;</a>
            </p>
        </div>

        <div class="bg-slate-900 rounded-2xl p-5 text-white shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-amber-400 uppercase tracking-wider">Antrean Aktif</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
            </div>
            <p class="font-display text-2xl font-bold mt-3">{{ $activeOrdersCount }} Unit</p>
            <p class="text-xs text-slate-400 mt-1">{{ $readyToPickupCount }} siap diambil &bull; {{ $unpaidOrdersCount }} belum lunas</p>
        </div>
    </div>

    <!-- Chart & Source Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-display font-bold text-base text-slate-900">Tren Pendapatan 7 Hari Terakhir</h2>
                    <p class="text-xs text-slate-500">Berdasarkan pembayaran yang telah diterima</p>
                </div>
                <a href="{{ route('dashboard.reports.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Detail Laporan &rarr;</a>
            </div>
            <div class="h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="font-display font-bold text-base text-slate-900">Sumber Pemesanan</h2>
                <p class="text-xs text-slate-500 mb-5">Distribusi kanal order pelanggan</p>

                <div class="space-y-3.5">
                    @php
                        $totalOrders = max(1, array_sum($sourceCounts));
                        $sourceMeta = [
                            'online' => ['label' => 'Booking Online', 'color' => 'bg-violet-500'],
                            'whatsapp' => ['label' => 'WhatsApp', 'color' => 'bg-emerald-500'],
                            'telepon' => ['label' => 'Telepon', 'color' => 'bg-sky-500'],
                            'walk_in' => ['label' => 'Datang Langsung', 'color' => 'bg-amber-500'],
                        ];
                    @endphp
                    @foreach ($sourceMeta as $key => $meta)
                        @php $pct = round(($sourceCounts[$key] / $totalOrders) * 100); @endphp
                        <div>
                            <div class="flex justify-between text-xs font-medium mb-1">
                                <span class="text-slate-700">{{ $meta['label'] }}</span>
                                <span class="text-slate-900 font-bold">{{ $sourceCounts[$key] }} ({{ $pct }}%)</span>
                            </div>
                            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $meta['color'] }} rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 grid grid-cols-2 gap-3 text-center">
                <div class="p-3 rounded-xl bg-slate-50">
                    <p class="font-display text-lg font-bold text-slate-900">{{ $totalCustomers }}</p>
                    <p class="text-[11px] text-slate-500">Total Pelanggan</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50">
                    <p class="font-display text-lg font-bold text-slate-900">{{ $totalVehicles }}</p>
                    <p class="text-[11px] text-slate-500">Unit Terdaftar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Queue Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-display font-bold text-base text-slate-900">Antrean &amp; Pengerjaan Aktif</h2>
                <p class="text-xs text-slate-500">Klik "Kelola" untuk mencatat pemeriksaan, biaya, dan pembayaran</p>
            </div>
            <a href="{{ route('dashboard.orders.index') }}" class="text-xs font-semibold text-slate-700 hover:text-slate-900">Semua Order &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Kode &amp; Jadwal</th>
                        <th class="px-6 py-3.5">Pelanggan</th>
                        <th class="px-6 py-3.5">Kendaraan</th>
                        <th class="px-6 py-3.5">Sumber</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Total Biaya</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($activeOrders as $order)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-display font-bold text-slate-900 block">{{ $order->booking_code }}</span>
                                <span class="text-xs text-slate-500">{{ $order->scheduled_date->format('d/m/Y') }} {{ $order->scheduled_time }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-900 block">{{ $order->customer->name }}</span>
                                <span class="text-xs text-slate-500">{{ $order->customer->phone }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-800 block">{{ $order->vehicle->plate_number }}</span>
                                <span class="text-xs text-slate-500">{{ $order->vehicle->full_name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <x-status-badge type="source" :value="$order->source" />
                            </td>
                            <td class="px-6 py-4">
                                <x-status-badge type="status" :value="$order->status" />
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-900 block">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</span>
                                <x-status-badge type="payment" :value="$order->payment_status" />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('dashboard.orders.show', $order) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500 text-sm">Belum ada antrean aktif saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartData),
                    backgroundColor: 'rgba(245, 158, 11, 0.85)',
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => 'Rp ' + v.toLocaleString('id-ID')
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
</script>
@endsection
