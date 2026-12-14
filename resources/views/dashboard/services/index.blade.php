@extends('layouts.dashboard')

@section('page_title', 'Master Layanan Bengkel')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Services List -->
    <div class="lg:col-span-2 space-y-4">
        @foreach ($services as $srv)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <form action="{{ route('dashboard.services.update', $srv) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $srv->category }}</span>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-500">{{ $srv->service_orders_count }} order</span>
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700">
                                <input type="checkbox" name="is_active" value="1" {{ $srv->is_active ? 'checked' : '' }} class="rounded text-amber-500">
                                Aktif di Website
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="name" value="{{ $srv->name }}" required class="px-3 py-2 rounded-xl border border-slate-200 text-sm font-bold text-slate-900">
                        <input type="text" name="category" value="{{ $srv->category }}" required class="px-3 py-2 rounded-xl border border-slate-200 text-sm">
                    </div>

                    <textarea name="description" rows="2" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700">{{ $srv->description }}</textarea>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div>
                                <label class="text-[11px] text-slate-500 block">Estimasi Harga (Rp)</label>
                                <input type="number" name="estimated_price" value="{{ $srv->estimated_price }}" required class="w-36 px-3 py-1.5 rounded-lg border border-slate-200 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="text-[11px] text-slate-500 block">Durasi</label>
                                <input type="text" name="estimated_duration" value="{{ $srv->estimated_duration }}" required class="w-32 px-3 py-1.5 rounded-lg border border-slate-200 text-sm">
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>

    <!-- Add Service Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
        <h3 class="font-display font-bold text-base text-slate-900 mb-4">Tambah Layanan Baru</h3>
        <form action="{{ route('dashboard.services.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Layanan *</label>
                <input type="text" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <input type="text" name="category" placeholder="Perawatan Berkala" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi *</label>
                <textarea name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Mulai (Rp) *</label>
                    <input type="number" name="estimated_price" required min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi *</label>
                    <input type="text" name="estimated_duration" value="1 - 2 Jam" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm cursor-pointer">
                Tambah Layanan
            </button>
        </form>
    </div>
</div>
@endsection
