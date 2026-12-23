@extends('layouts.public')

@section('title', 'Booking Servis Online')

@section('content')
<section class="py-12 lg:py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="font-mono text-xs uppercase tracking-widest text-[#D9381E] block">Formulir Pemesanan // Online</span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#141517] tracking-tight mt-2">Booking Jadwal Servis</h1>
            <p class="text-[#5C6066] text-sm mt-2">Isi data diri, kendaraan, dan keluhan Anda. Kode Booking akan langsung diterbitkan setelah formulir dikirim.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-[#D9381E] text-[#991B1B] text-sm">
                <p class="font-semibold mb-1">Mohon periksa kembali data Anda:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public.booking.store') }}" method="POST" class="bg-white border-2 border-[#141517] shadow-[6px_6px_0px_#141517] p-6 sm:p-8 space-y-8">
            @csrf

            <!-- Data Pelanggan -->
            <div class="space-y-4">
                <h2 class="font-mono text-xs uppercase tracking-widest text-[#141517] font-bold border-b border-[#141517]/15 pb-3">01. Data Pelanggan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">No. HP / WhatsApp *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] font-mono text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#141517] mb-1.5">Email (Opsional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                </div>
            </div>

            <!-- Data Kendaraan -->
            <div class="space-y-4">
                <h2 class="font-mono text-xs uppercase tracking-widest text-[#141517] font-bold border-b border-[#141517]/15 pb-3">02. Data Kendaraan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Nomor Polisi / Plat *</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" placeholder="Contoh: B 1234 XYZ" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] font-mono text-sm uppercase focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Merek Mobil *</label>
                        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Contoh: Toyota, Honda, Mitsubishi" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Model / Tipe *</label>
                        <input type="text" name="model" value="{{ old('model') }}" placeholder="Contoh: Innova Zenix, Civic RS" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Tahun (Opsional)</label>
                        <input type="number" name="year" value="{{ old('year') }}" placeholder="Contoh: 2022" min="1970" max="{{ date('Y') + 1 }}" class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] font-mono text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                </div>
            </div>

            <!-- Jadwal & Keluhan -->
            <div class="space-y-4">
                <h2 class="font-mono text-xs uppercase tracking-widest text-[#141517] font-bold border-b border-[#141517]/15 pb-3">03. Layanan, Jadwal &amp; Keluhan</h2>
                <div>
                    <label class="block text-xs font-semibold text-[#141517] mb-1.5">Pilih Layanan Utama</label>
                    <select name="service_id" class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                        <option value="">-- Konsultasi / Pemeriksaan Umum --</option>
                        @foreach ($services as $srv)
                            <option value="{{ $srv->id }}" {{ (string) old('service_id', $selectedServiceId) === (string) $srv->id ? 'selected' : '' }}>
                                {{ $srv->name }} (Mulai Rp {{ number_format($srv->estimated_price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Tanggal Kedatangan *</label>
                        <input type="date" name="scheduled_date" value="{{ old('scheduled_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] font-mono text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#141517] mb-1.5">Perkiraan Jam Datang *</label>
                        <select name="scheduled_time" required class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] font-mono text-sm focus:outline-none focus:border-[#141517] focus:bg-white">
                            @foreach (['08:30', '09:30', '10:30', '11:30', '13:00', '14:00', '15:00', '16:00'] as $time)
                                <option value="{{ $time }}" {{ old('scheduled_time') === $time ? 'selected' : '' }}>{{ $time }} WIB</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#141517] mb-1.5">Keluhan / Catatan Kendaraan *</label>
                    <textarea name="complaint" rows="3" required placeholder="Jelaskan keluhan kendaraan Anda (misal: mesin bergetar, AC tidak dingin, ganti oli rutin)..." class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white">{{ old('complaint') }}</textarea>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 bg-[#D9381E] hover:bg-[#B82D16] text-white font-semibold text-sm uppercase tracking-wider transition-colors cursor-pointer">
                    Konfirmasi Booking Servis
                </button>
                <p class="text-center text-xs text-[#5C6066] mt-3">Biaya perbaikan akan diinformasikan secara transparan setelah pemeriksaan mekanik.</p>
            </div>
        </form>
    </div>
</section>
@endsection
