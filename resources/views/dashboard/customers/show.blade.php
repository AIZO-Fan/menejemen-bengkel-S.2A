@extends('layouts.dashboard')

@section('page_title', 'Detail Pelanggan — ' . $customer->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Edit Customer -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit space-y-4">
        <h3 class="font-display font-bold text-base text-slate-900">Profil Pelanggan</h3>
        <form action="{{ route('dashboard.customers.update', $customer) }}" method="POST" class="space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama *</label>
                <input type="text" name="name" value="{{ $customer->name }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WA *</label>
                <input type="text" name="phone" value="{{ $customer->phone }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ $customer->email }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">{{ $customer->address }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm cursor-pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <!-- Vehicles & Service History -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="font-display font-bold text-base text-slate-900 mb-4">Kendaraan Terdaftar ({{ $customer->vehicles->count() }})</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse ($customer->vehicles as $veh)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="font-display font-bold text-slate-900 text-base">{{ $veh->plate_number }}</span>
                        <p class="text-sm text-slate-700 mt-0.5">{{ $veh->full_name }}</p>
                        <p class="text-xs text-slate-500 mt-1">Warna: {{ $veh->color ?? '-' }} &bull; KM: {{ $veh->mileage ? number_format($veh->mileage, 0, ',', '.') : '-' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada kendaraan terdaftar.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="font-display font-bold text-base text-slate-900 mb-4">Riwayat Servis ({{ $customer->serviceOrders->count() }})</h3>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse ($customer->serviceOrders as $ord)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <a href="{{ route('dashboard.orders.show', $ord) }}" class="font-display font-bold text-slate-900 hover:text-amber-600">{{ $ord->booking_code }}</a>
                            <p class="text-xs text-slate-500">{{ $ord->scheduled_date->format('d/m/Y') }} &bull; {{ $ord->vehicle->plate_number }} &bull; {{ \Illuminate\Support\Str::limit($ord->complaint, 50) }}</p>
                        </div>
                        <div class="text-right">
                            <x-status-badge type="status" :value="$ord->status" />
                            <span class="block text-xs font-semibold text-slate-900 mt-1">Rp {{ number_format($ord->total_cost, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada riwayat servis.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
