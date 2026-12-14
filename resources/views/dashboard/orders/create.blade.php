@extends('layouts.dashboard')

@section('page_title', 'Tambah Pemesanan Servis Baru')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('dashboard.orders.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        @csrf

        <div class="border-b border-slate-200 pb-4">
            <h2 class="font-display text-lg font-bold text-slate-900">Input Order Servis (WA / Telepon / Walk-in / Online)</h2>
            <p class="text-xs text-slate-500 mt-1">Gunakan form ini untuk mencatat pelanggan yang memesan lewat WhatsApp, telepon, atau datang langsung ke bengkel.</p>
        </div>

        <!-- Source & Mode -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Sumber Pemesanan *</label>
                <select name="source" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-amber-500">
                    @foreach (\App\Models\ServiceOrder::SOURCES as $k => $v)
                        <option value="{{ $k }}" {{ old('source', 'whatsapp') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tipe Pelanggan *</label>
                <select name="customer_mode" id="customer_mode" onchange="toggleCustomerMode(this.value)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-amber-500">
                    <option value="new" {{ old('customer_mode', 'new') === 'new' ? 'selected' : '' }}>Pelanggan / Kendaraan Baru</option>
                    <option value="existing" {{ old('customer_mode') === 'existing' ? 'selected' : '' }}>Pilih Pelanggan Terdaftar</option>
                </select>
            </div>
        </div>

        <!-- Existing Customer Vehicle -->
        <div id="existing_section" class="{{ old('customer_mode', 'new') === 'existing' ? '' : 'hidden' }} p-4 rounded-xl bg-slate-50 border border-slate-200">
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Kendaraan Pelanggan *</label>
            <select name="existing_vehicle_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-amber-500">
                <option value="">-- Pilih Kendaraan --</option>
                @foreach ($customers as $cust)
                    @foreach ($cust->vehicles as $veh)
                        <option value="{{ $veh->id }}" {{ (string) old('existing_vehicle_id') === (string) $veh->id ? 'selected' : '' }}>
                            {{ $veh->plate_number }} — {{ $veh->full_name }} ({{ $cust->name }} / {{ $cust->phone }})
                        </option>
                    @endforeach
                @endforeach
            </select>
        </div>

        <!-- New Customer & Vehicle -->
        <div id="new_section" class="{{ old('customer_mode', 'new') === 'existing' ? 'hidden' : '' }} space-y-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-600">Data Pelanggan &amp; Kendaraan</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Plat Nomor *</label>
                    <input type="text" name="plate_number" value="{{ old('plate_number') }}" placeholder="B 1234 XYZ" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Merek Mobil *</label>
                    <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Toyota" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Model / Tipe *</label>
                    <input type="text" name="model" value="{{ old('model') }}" placeholder="Avanza" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun</label>
                    <input type="number" name="year" value="{{ old('year') }}" placeholder="2021" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                </div>
            </div>
        </div>

        <!-- Schedule & Complaint -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Layanan Utama</label>
                <select name="service_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Pemeriksaan Umum</option>
                    @foreach ($services as $srv)
                        <option value="{{ $srv->id }}" {{ (string) old('service_id') === (string) $srv->id ? 'selected' : '' }}>{{ $srv->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal *</label>
                <input type="date" name="scheduled_date" value="{{ old('scheduled_date', date('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jam</label>
                <input type="text" name="scheduled_time" value="{{ old('scheduled_time', now()->format('H:i')) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keluhan / Permintaan Servis *</label>
            <textarea name="complaint" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('complaint') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('dashboard.orders.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">Simpan Order</button>
        </div>
    </form>
</div>

<script>
    function toggleCustomerMode(val) {
        document.getElementById('existing_section').classList.toggle('hidden', val !== 'existing');
        document.getElementById('new_section').classList.toggle('hidden', val === 'existing');
    }
</script>
@endsection
