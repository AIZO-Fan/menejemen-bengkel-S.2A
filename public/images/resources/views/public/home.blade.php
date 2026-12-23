@extends('layouts.public')

@section('title', $setting->name . ' — ' . $setting->tagline)

@section('content')
    <!-- Hero: editorial introduction + workshop identity + quick tracking -->
    <section class="public-hero-section relative overflow-hidden border-b border-[#141517]/10">
        <div class="public-hero-grid-pattern" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 lg:pt-20 pb-12 sm:pb-14 lg:pb-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <div class="lg:col-span-6 public-hero-copy">
                    <div class="inline-flex items-center gap-3 px-3.5 py-2 border border-[#D8D4CB] bg-white/70">
                        <span class="public-eyebrow-mark" aria-hidden="true"></span>
                        <span class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.19em] text-[#5C6066]">Penerimaan Servis &amp; Perawatan Berkala</span>
                    </div>

                    <h1 class="public-hero-title font-display text-[2.65rem] sm:text-6xl lg:text-[4.35rem] font-bold text-[#141517] tracking-[-0.06em] leading-[0.99] mt-7 max-w-3xl">
                        Servis tepat.<br>
                        <span class="public-title-accent">Biaya jelas.</span><br>
                        Hati lebih tenang.
                    </h1>

                    <p class="text-[#55575B] text-base sm:text-lg leading-[1.85] max-w-xl mt-6">
                        {{ $setting->description }} Pesan jadwal kedatangan tanpa antre, pantau pengerjaan mekanik, dan setujui rincian biaya sebelum perbaikan dimulai.
                    </p>

                    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 mt-8">
                        <a href="{{ route('public.booking') }}" class="public-button public-button-primary inline-flex items-center justify-center gap-3 px-6 sm:px-7 py-4 bg-[#D9381E] text-white font-bold text-[10px] sm:text-[11px] tracking-[0.14em] uppercase transition-all">
                            Booking Jadwal Servis <span aria-hidden="true">↓</span>
                        </a>
                        <a href="#layanan" class="public-button public-button-outline inline-flex items-center justify-center gap-3 px-6 sm:px-7 py-4 border border-[#141517]/25 bg-white/80 text-[#141517] font-bold text-[10px] sm:text-[11px] tracking-[0.14em] uppercase transition-all">
                            Jelajahi Layanan <span aria-hidden="true">↓</span>
                        </a>
                    </div>

                    <div class="public-hero-note flex items-center gap-3 mt-8 pt-5 border-t border-[#141517]/15 max-w-xl">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-[#141517] text-white font-mono text-[10px] font-bold">S.2A</span>
                        <p class="text-[11px] sm:text-xs text-[#686A6D] leading-5">Proses servis transparan, dari pemeriksaan awal hingga kendaraan siap digunakan.</p>
                    </div>
                </div>

                <div class="lg:col-span-6 public-hero-side">
                    <!-- Decorative workshop illustration. It does not depend on backend data. -->
                    <div class="public-workshop-visual relative overflow-hidden bg-[#17191C] text-white min-h-[250px] sm:min-h-[310px] lg:min-h-[330px]">
                        <div class="public-visual-grid" aria-hidden="true"></div>
                        <div class="relative z-10 flex items-start justify-between p-5 sm:p-7">
                            <div>
                                <span class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.22em] text-white/55">Bengkel S.2A</span>
                                <p class="font-display text-xl sm:text-2xl font-bold tracking-tight mt-2"> Presisi Mekanik<br>Performa Maksimal.</p>
                            </div>
                            <span class="public-visual-index font-mono text-[10px] text-white/45">EST. / 2006</span>
                        </div>
                        <div class="public-car-illustration absolute inset-x-3 sm:inset-x-7 bottom-5 sm:bottom-7" aria-hidden="true">
                            <svg viewBox="0 0 620 230" role="presentation" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M68 155L91 111C98 98 110 89 126 85L191 69L237 32C247 24 260 20 274 20H389C404 20 419 27 428 39L464 83L520 98C536 102 549 114 554 130L566 155V183H53V165C53 160 59 155 68 155Z" stroke="#F4F2ED" stroke-width="3" stroke-linejoin="round"/>
                                <path d="M205 72L246 39C253 33 263 30 274 30H387C397 30 407 35 414 44L444 82L205 72Z" fill="#D9381E" fill-opacity=".18" stroke="#D9381E" stroke-width="2.5"/>
                                <path d="M73 145H548M123 105L184 92M474 95L516 108" stroke="#F4F2ED" stroke-opacity=".5" stroke-width="2"/>
                                <path d="M260 124H395M290 141H365" stroke="#D9381E" stroke-width="3" stroke-linecap="round"/>
                                <circle cx="151" cy="177" r="28" fill="#17191C" stroke="#F4F2ED" stroke-width="5"/>
                                <circle cx="151" cy="177" r="10" fill="#D9381E"/>
                                <circle cx="469" cy="177" r="28" fill="#17191C" stroke="#F4F2ED" stroke-width="5"/>
                                <circle cx="469" cy="177" r="10" fill="#D9381E"/>
                                <path d="M34 207H585" stroke="#F4F2ED" stroke-opacity=".22" stroke-width="2" stroke-dasharray="5 8"/>
                            </svg>
                        </div>
                        <div class="absolute bottom-4 left-5 sm:left-7 z-10 flex items-center gap-2">
                            <span class="public-live-dot"></span>
                            <span class="font-mono text-[8px] sm:text-[9px] uppercase tracking-[0.18em] text-white/65">Workshop care · customer first</span>
                        </div>
                        <div class="public-visual-red-block absolute top-0 right-0 w-3 h-full bg-[#D9381E]" aria-hidden="true"></div>
                    </div>

                    <!-- Quick vehicle tracking: keep existing GET route and query field. -->
                    <div class="public-track-card relative z-20 bg-white border border-[#141517]/15 shadow-[8px_8px_0px_#D9381E] mx-3 sm:mx-7 -mt-5 sm:-mt-7">
                        <div class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 bg-[#F7F6F2] border-b border-[#141517]/10">
                            <div>
                                <span class="font-mono text-[9px] uppercase tracking-[0.2em] text-[#D9381E]">Customer portal</span>
                                <h2 class="font-display text-lg sm:text-xl font-bold text-[#141517] mt-1">Lacak progres kendaraan</h2>
                            </div>
                            <span class="hidden sm:inline-flex items-center gap-2 font-mono text-[9px] uppercase tracking-widest text-[#686A6D]"><span class="public-live-dot"></span> Live track</span>
                        </div>
                        <div class="p-5 sm:p-6">
                            <p class="text-sm text-[#686A6D] leading-6 mb-4">Masukkan kode booking atau nomor polisi untuk melihat status pemeriksaan dan rincian biaya.</p>
                            <form action="{{ route('public.track') }}" method="GET" class="public-track-form">
                                <label for="quick-track-q" class="block font-mono text-[9px] uppercase tracking-[0.16em] text-[#686A6D] mb-2">Kode Booking / No. Polisi</label>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input
                                        id="quick-track-q"
                                        type="text"
                                        name="q"
                                        placeholder="Contoh: BG-0000-MN"
                                        required
                                        class="public-track-input min-w-0 flex-1 px-4 py-3.5 bg-[#F7F6F2] border border-[#D8D5CE] text-[#141517] placeholder-[#98958E] font-mono text-xs sm:text-sm uppercase focus:outline-none focus:border-[#D9381E] focus:bg-white transition-colors"
                                    >
                                    <button type="submit" class="public-button public-track-submit inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-[#141517] hover:bg-[#D9381E] text-white font-bold text-[10px] uppercase tracking-[0.13em] transition-colors cursor-pointer">
                                        Cek Status <span aria-hidden="true">↓</span>
                                    </button>
                                </div>
                            </form>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-[#141517]/10 text-[10px] sm:text-[11px]">
                                <span class="font-mono text-[#77756F]">{{ $setting->operating_hours }}</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#D9381E] hover:text-[#A92713] transition-colors">Butuh bantuan? Klik WhatsApp disini</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Workshop trust facts -->
            <div class="public-stats-grid grid grid-cols-1 sm:grid-cols-3 mt-12 sm:mt-14 border-y border-[#141517]/15">
                <div class="public-stat-item flex items-center gap-4 py-5 sm:py-6 sm:pr-6">
                    <span class="font-mono text-2xl sm:text-3xl font-bold text-[#D9381E] tracking-tight">{{ number_format($completedCount + 1000) }}+</span>
                    <span class="text-[10px] sm:text-xs text-[#686A6D] leading-5">Unit selesai<br>ditangani</span>
                </div>
                <div class="public-stat-item flex items-center gap-4 py-5 sm:py-6 sm:px-6 border-t sm:border-t-0 sm:border-l border-[#141517]/15">
                    <span class="font-mono text-2xl sm:text-3xl font-bold text-[#141517] tracking-tight">100%</span>
                    <span class="text-[10px] sm:text-xs text-[#686A6D] leading-5">Persetujuan biaya<br>di awal</span>
                </div>
                <div class="public-stat-item flex items-center gap-4 py-5 sm:py-6 sm:px-6 border-t sm:border-t-0 sm:border-l border-[#141517]/15">
                    <span class="font-mono text-2xl sm:text-3xl font-bold text-[#141517] tracking-tight">SOP</span>
                    <span class="text-[10px] sm:text-xs text-[#686A6D] leading-5">Standar pengerjaan<br>mekanik</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Services catalogue -->
    <section id="layanan" class="public-services-section py-16 sm:py-20 lg:py-24 bg-white border-b border-[#141517]/10 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="public-section-heading flex flex-col lg:flex-row lg:items-end justify-between gap-6 sm:gap-8 mb-9 sm:mb-12">
                <div class="max-w-2xl">
                    <span class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.22em] text-[#D9381E] block">01 / Katalog &amp; Estimasi</span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-[#141517] tracking-[-0.045em] mt-3">Perawatan yang tepat<br class="hidden sm:block"> untuk setiap perjalanan.</h2>
                </div>
                <div class="lg:max-w-sm lg:pb-1">
                    <span class="block w-10 h-[3px] bg-[#D9381E] mb-4"></span>
                    <p class="text-[#686A6D] text-sm leading-7">Pilih layanan sesuai kebutuhan kendaraan. Harga merupakan estimasi awal dan biaya final akan dikonfirmasi setelah pemeriksaan fisik.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                @forelse ($services as $service)
                    <article class="public-service-card group relative overflow-hidden border border-[#E1DED7] p-5 sm:p-6 lg:p-7 bg-[#F8F7F3] flex flex-col justify-between">
                        <span class="public-service-card-accent absolute top-0 left-0 h-1 w-full bg-[#D9381E]" aria-hidden="true"></span>
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-7">
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#5C6066] border border-[#D8D4CB] px-3 py-1.5 bg-white">{{ $service->category }}</span>
                                <span class="font-mono text-[9px] text-[#77756F]">{{ $service->estimated_duration }}</span>
                            </div>
                            <span class="font-mono text-[10px] text-[#C5C0B6] tracking-[0.18em]">SERVICE / {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="font-display text-xl sm:text-2xl font-bold text-[#141517] group-hover:text-[#D9381E] transition-colors tracking-tight mt-2">{{ $service->name }}</h3>
                            <p class="text-sm text-[#686A6D] mt-3 leading-7">{{ $service->description }}</p>
                        </div>
                        <div class="mt-8 pt-5 border-t border-[#DEDAD2] flex items-end justify-between gap-4">
                            <div>
                                <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-[#89867F] block mb-1.5">Estimasi mulai</span>
                                <span class="font-mono font-bold text-[#141517] text-base sm:text-lg">Rp {{ number_format($service->estimated_price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('public.booking', ['service_id' => $service->id]) }}" class="public-service-link inline-flex items-center gap-2 px-3.5 py-2.5 border border-[#141517] text-[#141517] hover:bg-[#141517] hover:text-white font-mono text-[9px] font-bold uppercase tracking-wider transition-colors">
                                Pilih layanan <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="public-services-empty md:col-span-2 lg:col-span-3 border border-dashed border-[#CBC7BE] bg-[#F8F7F3] px-6 py-12 sm:py-14 text-center">
                        <span class="public-empty-icon inline-flex items-center justify-center w-14 h-14 border border-[#D9D5CC] bg-white text-[#D9381E] mb-5">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5 4.5 8h15l1.5 5.5M5 13.5h14M6 17.5h.01M18 17.5h.01M5 13.5v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4M7 8l1-3h8l1 3" />
                            </svg>
                        </span>
                        <h3 class="font-display text-lg sm:text-xl font-bold text-[#141517]">Daftar layanan sedang diperbarui</h3>
                        <p class="text-sm text-[#77756F] leading-6 max-w-md mx-auto mt-2">Silakan hubungi bengkel untuk mendapatkan informasi layanan dan estimasi biaya terbaru.</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="public-empty-link inline-flex items-center gap-2 mt-5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#D9381E] hover:text-[#A92713] transition-colors">Hubungi bengkel <span aria-hidden="true">↗</span></a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Workshop process -->
    <section class="public-process-section py-16 sm:py-20 lg:py-24 bg-[#17191C] text-white relative overflow-hidden">
        <div class="public-process-pattern" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 sm:mb-14">
                <div class="max-w-2xl">
                    <span class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.22em] text-[#F07860] block">02 / Prosedur Kerja</span>
                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-[-0.045em] mt-3">Jelas di setiap<br class="hidden sm:block"> tahap pengerjaan.</h2>
                </div>
                <p class="text-sm text-white/60 leading-7 max-w-sm">Setiap kendaraan melalui proses yang terarah. Anda mengetahui apa yang dikerjakan dan kapan kendaraan siap diambil.</p>
            </div>

            @php
                $steps = [
                    ['num' => '01', 'title' => 'Daftar Jadwal', 'desc' => 'Booking slot kedatangan via website atau WhatsApp agar kendaraan langsung ditangani tanpa antre lama.'],
                    ['num' => '02', 'title' => 'Cek Fisik & Estimasi', 'desc' => 'Kepala mekanik memeriksa keluhan kendaraan dan menyusun rincian biaya yang transparan sebelum pengerjaan.'],
                    ['num' => '03', 'title' => 'Pengerjaan di Pit', 'desc' => 'Mekanik mengerjakan servis sesuai SOP. Progres unit bisa Anda pantau kapan saja lewat menu Cek Status.'],
                    ['num' => '04', 'title' => 'Pembayaran & Nota', 'desc' => 'Pembayaran fleksibel (Tunai, QRIS, Transfer, Debit) lengkap dengan nota digital yang tercatat rapi.'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-white/15 border border-white/15">
                @foreach ($steps as $st)
                    <article class="public-process-card bg-[#202226] p-5 sm:p-6 lg:p-7 min-h-[225px] flex flex-col">
                        <div class="flex items-center justify-between gap-3 mb-8">
                            <span class="font-mono text-3xl font-bold text-[#F07860] tracking-tight">{{ $st['num'] }}</span>
                            <span class="public-process-line h-px flex-1 bg-white/20"></span>
                            <span class="font-mono text-[8px] uppercase tracking-[0.16em] text-white/35">Step</span>
                        </div>
                        <h3 class="font-display text-lg font-bold text-white tracking-tight">{{ $st['title'] }}</h3>
                        <p class="text-sm text-white/55 mt-3 leading-7">{{ $st['desc'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mt-8 sm:mt-10">
                <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-white/40">Bengkel S.2A / Service procedure</p>
                <a href="{{ route('public.booking') }}" class="public-process-cta inline-flex items-center justify-center gap-3 text-[10px] font-bold uppercase tracking-[0.14em] text-white hover:text-[#F07860] transition-colors">Jadwalkan servis Anda <span aria-hidden="true">↓</span></a>
            </div>
        </div>
    </section>
@endsection
