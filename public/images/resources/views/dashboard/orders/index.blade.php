@extends('layouts.dashboard')

@section('page_title', 'Pemesanan & Pengerjaan Servis')

@section('content')
<div class="space-y-6">
    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs">
        <form action="{{ route('dashboard.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, plat..." class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-amber-500">

            <select name="status" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-amber-500">
                <option value="">Semua Status</option>
                @foreach (\App\Models\ServiceOrder::STATUSES as $k => $v)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>

            <select name="source" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-amber-500">
                <option value="">Semua Sumber</option>
                @foreach (\App\Models\ServiceOrder::SOURCES as $k => $v)
                    <option value="{{ $k }}" {{ request('source') === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>

            <select name="payment_status" class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-amber-500">
                <option value="">Semua Pembayaran</option>
                @foreach (\App\Models\ServiceOrder::PAYMENT_STATUSES as $k => $v)
                    <option value="{{ $k }}" {{ request('payment_status') === $k ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">Filter</button>
                <a href="{{ route('dashboard.orders.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium">Reset</a>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Kode &amp; Tanggal</th>
                        <th class="px-6 py-3.5">Pelanggan</th>
                        <th class="px-6 py-3.5">Kendaraan</th>
                        <th class="px-6 py-3.5">Sumber</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Biaya &amp; Bayar</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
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
                            <td class="px-6 py-4 text-right space-x-1">
                                <a href="{{ route('dashboard.orders.show', $order) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">Kelola</a>
                                <a href="{{ route('dashboard.orders.invoice', $order) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold">Nota</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">Tidak ada data pemesanan yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
