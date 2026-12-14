@extends('layouts.public')

@section('title', $setting->name . ' — ' . $setting->tagline)

@section('content')
    <!-- Hero Section -->
    <section class="border-b border-[#141517]/15 bg-[#F4F2ED]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-start">
                <!-- Left Editorial Column -->
                <div class="lg:col-span-7 space-y-7">
                    <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-widest text-[#5C6066]">
                        <span class="inline-block w-6 h-[2px] bg-[#D9381E]"></span>
                        <span>Penerimaan Servis &amp; Perawatan Berkala</span>
                    </div>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.4rem] font-bold text-[#141517] tracking-tight leading-[1.06]">
                        Servis jujur, estimasi jelas sebelum kunci diputar.
                    </h1>

                    <p class="text-[#4A4D52] text-base sm:text-lg leading-relaxed max-w-2xl">
                        {{ $setting->description }} Pesan jadwal kedatangan tanpa antre, pantau pengerjaan mekanik langsung dari HP, dan setujui rincian biaya sebelum perbaikan dimulai.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('public.booking') }}" class="px-7 py-3.5 bg-[#D9381E] hover:bg-[#B82D16] text-white font-semibold text-sm tracking-wide uppercase transition-colors">
                            Booking Jadwal Servis &rarr;
                        </a>
                        <a href="#layanan" class="px-7 py-3.5 border border-[#141517]/25 bg-white hover:border-[#141517] text-[#141517] font-semibold text-sm tracking-wide uppercase transition-colors">
                            Lihat Daftar Harga
                        </a>
                    </div>

                    <!-- Workshop Spec Strip -->
                    <div class="grid grid-cols-3 gap-6 pt-8 mt-4 border-t border-[#141517]/15 max-w-xl">
                        <div>
                            <p class="font-mono text-2xl sm:text-3xl font-bold text-[#141517] tracking-tight">{{ number_format($completedCount + 1240) }}+</p>
                            <p class="text-xs text-[#5C6066] mt-1">Unit selesai ditangani</p>
                        </div>
                        <div>
                            <p class="font-mono text-2xl sm:text-3xl font-bold text-[#D9381E] tracking-tight">100%</p>
                            <p class="text-xs text-[#5C6066] mt-1">Persetujuan biaya di awal</p>
                        </div>
                        <div>
                            <p class="font-mono text-2xl sm:text-3xl font-bold text-[#141517] tracking-tight">SOP</p>
                            <p class="text-xs text-[#5C6066] mt-1">Garansi kerja mekanik</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Job Card / Quick Track -->
                <div class="lg:col-span-5">
                    <div class="bg-white border-2 border-[#141517] shadow-[6px_6px_0px_#141517]">
                        <div class="bg-[#141517] text-white px-6 py-3.5 flex items-center justify-between">
                            <span class="font-mono text-xs uppercase tracking-widest">Work Order // Cek Status</span>
                            <span class="font-mono text-[11px] text-[#A3A098]">LIVE TRACK</span>
                        </div>

                        <div class="p-6 sm:p-7 space-y-5">
                            <div>
                                <h2 class="font-display text-xl font-bold text-[#141517]">Lacak Progres Kendaraan</h2>
                                <p class="text-sm text-[#5C6066] mt-1.5 leading-relaxed">
                                    Masukkan <strong class="text-[#141517]">Kode Booking</strong> atau <strong class="text-[#141517]">Plat Nomor</strong> untuk melihat status pemeriksaan dan rincian biaya.
                                </p>
                            </div>

                            <form action="{{ route('public.track') }}" method="GET" class="space-y-3">
                                <div>
                                    <label for="quick-track-q" class="block font-mono text-[11px] uppercase tracking-wider text-[#5C6066] mb-1.5">
                                        Kode Booking / No. Polisi
                                    </label>
                                    <input
                                        id="quick-track-q"
                                        type="text"
                                        name="q"
                                        placeholder="BKL-261213-M2N3 atau B 1173 ERT"
                                        required
                                        class="w-full px-4 py-3 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] placeholder-[#8C8F94] font-mono text-sm uppercase focus:outline-none focus:border-[#141517] focus:bg-white transition-colors"
                                    >
                                </div>
                                <button type="submit" class="w-full py-3.5 bg-[#141517] hover:bg-[#D9381E] text-white font-semibold text-xs uppercase tracking-widest transition-colors cursor-pointer">
                                    Periksa Status Sekarang
                                </button>
                            </form>

                            <div class="pt-4 border-t border-[#141517]/12 flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-mono text-[#5C6066]">{{ $setting->operating_hours }}</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" class="font-semibold text-[#D9381E] hover:underline">
                                    Tanya via WhatsApp &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Pricelist Grid -->
    <section id="layanan" class="py-16 lg:py-20 bg-white border-b border-[#141517]/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="font-mono text-xs uppercase tracking-widest text-[#D9381E] block">01 / Katalog &amp; Estimasi</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#141517] tracking-tight mt-2">Daftar Layanan Bengkel</h2>
                </div>
                <p class="text-[#5C6066] text-sm max-w-md leading-relaxed">
                    Harga di bawah merupakan estimasi awal. Biaya final dikonfirmasi setelah mekanik memeriksa kondisi fisik kendaraan Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 border-t border-l border-[#141517]/15">
                @foreach ($services as $service)
                    <div class="group border-r border-b border-[#141517]/15 p-6 sm:p-7 bg-white hover:bg-[#FAF9F6] transition-colors flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-[#5C6066] border border-[#141517]/15 px-2.5 py-0.5 bg-[#F4F2ED]">
                                    {{ $service->category }}
                                </span>
                                <span class="font-mono text-xs text-[#5C6066]">{{ $service->estimated_duration }}</span>
                            </div>

                            <h3 class="font-display text-xl font-bold text-[#141517] group-hover:text-[#D9381E] transition-colors">
                                {{ $service->name }}
                            </h3>
                            <p class="text-sm text-[#5C6066] mt-2.5 leading-relaxed">
                                {{ $service->description }}
                            </p>
                        </div>

                        <div class="mt-7 pt-5 border-t border-[#141517]/10 flex items-end justify-between gap-4">
                            <div>
                                <span class="font-mono text-[10px] uppercase tracking-wider text-[#8C8F94] block">Mulai dari</span>
                                <span class="font-mono font-bold text-[#141517] text-lg">Rp {{ number_format($service->estimated_price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('public.booking', ['service_id' => $service->id]) }}" class="px-4 py-2 border border-[#141517] text-[#141517] hover:bg-[#141517] hover:text-white font-mono text-xs font-semibold uppercase tracking-wider transition-colors">
                                Pilih &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4-Step Workshop Procedure -->
    <section class="py-16 lg:py-20 bg-[#F4F2ED]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12">
                <span class="font-mono text-xs uppercase tracking-widest text-[#D9381E] block">02 / Prosedur Kerja</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#141517] tracking-tight mt-2">Dari Masuk Pit Hingga Serah Kunci</h2>
            </div>

            @php
                $steps = [
                    ['num' => '01', 'title' => 'Daftar Jadwal', 'desc' => 'Booking slot kedatangan via website atau WhatsApp agar kendaraan langsung ditangani tanpa antre lama.'],
                    ['num' => '02', 'title' => 'Cek Fisik & Estimasi', 'desc' => 'Kepala mekanik memeriksa keluhan kendaraan dan menyusun rincian biaya yang transparan sebelum pengerjaan.'],
                    ['num' => '03', 'title' => 'Pengerjaan di Pit', 'desc' => 'Mekanik mengerjakan servis sesuai SOP. Progres unit bisa Anda pantau kapan saja lewat menu Cek Status.'],
                    ['num' => '04', 'title' => 'Pembayaran & Nota', 'desc' => 'Pembayaran fleksibel (Tunai, QRIS, Transfer, Debit) lengkap dengan nota digital yang tercatat rapi.'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-[#141517]/20 lg:divide-x divide-[#141517]/15">
                @foreach ($steps as $st)
                    <div class="pt-7 pb-4 sm:px-6 first:pl-0 last:pr-0 border-b sm:border-b-0 border-[#141517]/15">
                        <span class="font-mono text-sm font-bold text-[#D9381E] tracking-widest">[{{ $st['num'] }}]</span>
                        <h3 class="font-display text-lg font-bold text-[#141517] mt-3">{{ $st['title'] }}</h3>
                        <p class="text-sm text-[#5C6066] mt-2 leading-relaxed">{{ $st['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
