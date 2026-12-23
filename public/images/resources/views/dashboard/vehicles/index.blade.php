@extends('layouts.dashboard')

@section('page_title', 'Data Kendaraan Pelanggan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Vehicle List -->
    <div class="lg:col-span-2 space-y-4">
        <form action="{{ route('dashboard.vehicles.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari plat nomor, merek, model, atau pemilik..." class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold cursor-pointer">Cari</button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Plat Nomor</th>
                            <th class="px-6 py-3.5">Kendaraan</th>
                            <th class="px-6 py-3.5">Pemilik</th>
                            <th class="px-6 py-3.5 text-center">Servis</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($vehicles as $veh)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-6 py-4 font-display font-bold text-slate-900">{{ $veh->plate_number }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800 block">{{ $veh->full_name }}</span>
                                    <span class="text-xs text-slate-500">{{ $veh->color ?? '-' }} &bull; {{ $veh->mileage ? number_format($veh->mileage, 0, ',', '.') . ' km' : '-' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('dashboard.customers.show', $veh->customer) }}" class="font-medium text-slate-800 hover:text-amber-600">{{ $veh->customer->name }}</a>
                                    <span class="text-xs text-slate-500 block">{{ $veh->customer->phone }}</span>
                                </td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $veh->service_orders_count }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('dashboard.vehicles.destroy', $veh) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada data kendaraan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($vehicles->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">{{ $vehicles->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Add Vehicle Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
        <h3 class="font-display font-bold text-base text-slate-900 mb-4">Tambah Kendaraan</h3>
        <form action="{{ route('dashboard.vehicles.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pemilik (Pelanggan) *</label>
                <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($customers as $cust)
                        <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Plat Nomor *</label>
                <input type="text" name="plate_number" placeholder="B 1234 XYZ" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm uppercase">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Merek *</label>
                    <input type="text" name="brand" placeholder="Toyota" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Model *</label>
                    <input type="text" name="model" placeholder="Avanza" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun</label>
                    <input type="number" name="year" placeholder="2022" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Warna</label>
                    <input type="text" name="color" placeholder="Hitam" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kilometer (km)</label>
                <input type="number" name="mileage" placeholder="35000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm cursor-pointer">
                Simpan Kendaraan
            </button>
        </form>
    </div>
</div>
@endsection
