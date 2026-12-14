@extends('layouts.dashboard')

@section('page_title', 'Laporan Pendapatan Bengkel')

@section('content')
<div class="space-y-6">
    <!-- Period Tabs & Filter -->
    <div class="no-print bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard.reports.index', ['period' => 'harian']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ $period === 'harian' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Harian</a>
                <a href="{{ route('dashboard.reports.index', ['period' => 'mingguan']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ $period === 'mingguan' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Mingguan</a>
                <a href="{{ route('dashboard.reports.index', ['period' => 'bulanan']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors {{ $period === 'bulanan' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Bulanan</a>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer">
                    Cetak Laporan
                </button>
                <a href="{{ route('dashboard.reports.export', request()->query()) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Export CSV
                </a>
            </div>
        </div>

        <form action="{{ route('dashboard.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-3 pt-3 border-t border-slate-100">
            <input type="hidden" name="period" value="custom">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $start->format('Y-m-d') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $end->format('Y-m-d') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold cursor-pointer">Terapkan Rentang</button>
        </form>
    </div>

    <!-- Summary Header -->
    <div class="bg-slate-900 rounded-2xl p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-widest text-amber-400 font-semibold">Periode Laporan</span>
            <h2 class="font-display text-2xl font-bold mt-1">{{ $periodLabel }}</h2>
        </div>
        <div class="sm:text-right">
            <span class="text-xs text-slate-400 block">Total Pendapatan Diterima</span>
            <span class="font-display text-3xl font-bold text-emerald-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            <span class="text-xs text-slate-400 block mt-0.5">{{ $transactionCount }} transaksi pembayaran</span>
        </div>
    </div>

    <!-- Breakdown Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($byMethod as $method)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <span class="text-xs font-semibold text-slate-500">{{ $method['label'] }}</span>
                <p class="font-display text-xl font-bold text-slate-900 mt-2">Rp {{ number_format($method['total'], 0, ',', '.') }}</p>
                <span class="text-xs text-slate-400">{{ $method['count'] }} transaksi</span>
            </div>
        @endforeach
    </div>

    <!-- Chart & Jasa vs Sparepart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="font-display font-bold text-base text-slate-900 mb-4">Grafik Pendapatan Periode Ini</h3>
            <div class="h-60">
                <canvas id="reportChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h3 class="font-display font-bold text-base text-slate-900">Komposisi Tagihan Order</h3>
            <div class="p-4 rounded-xl bg-sky-50 border border-sky-100">
                <span class="text-xs font-semibold text-sky-700">Pendapatan Jasa Mekanik</span>
                <p class="font-display text-xl font-bold text-slate-900 mt-1">Rp {{ number_format($jasaRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-100">
                <span class="text-xs font-semibold text-amber-700">Penjualan Suku Cadang</span>
                <p class="font-display text-xl font-bold text-slate-900 mt-1">Rp {{ number_format($sparepartRevenue, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="font-display font-bold text-base text-slate-900">Rincian Transaksi Pembayaran</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Waktu Bayar</th>
                        <th class="px-6 py-3.5">Kode Order</th>
                        <th class="px-6 py-3.5">Pelanggan &amp; Kendaraan</th>
                        <th class="px-6 py-3.5">Metode</th>
                        <th class="px-6 py-3.5 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $p)
                        <tr>
                            <td class="px-6 py-3.5 text-slate-600">{{ $p->paid_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-3.5 font-display font-bold text-slate-900">
                                <a href="{{ route('dashboard.orders.show', $p->service_order_id) }}" class="hover:text-amber-600">
                                    {{ $p->serviceOrder->booking_code ?? '-' }}
                                </a>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="font-semibold text-slate-900 block">{{ $p->serviceOrder->customer->name ?? '-' }}</span>
                                <span class="text-xs text-slate-500">{{ $p->serviceOrder->vehicle->plate_number ?? '' }} &bull; {{ $p->serviceOrder->vehicle->full_name ?? '' }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $p->method_label }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right font-bold text-emerald-700">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada transaksi pembayaran pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const rCtx = document.getElementById('reportChart');
    if (rCtx) {
        new Chart(rCtx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartValues),
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.15)',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: (v) => 'Rp ' + v.toLocaleString('id-ID') },
                        grid: { color: '#f1f5f9' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
</script>
@endsection
