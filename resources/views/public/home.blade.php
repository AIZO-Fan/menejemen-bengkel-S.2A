
@extends('layouts.public')

@section('title', $setting->name . ' — ' . $setting->tagline)

@section('content')

    {{-- =====================================================
         01. HOMEPAGE - HERO SECTION
         Bagian utama homepage: judul, deskripsi, dan foto bengkel.
    ====================================================== --}}

    @php
        /*
         * 01A. DAFTAR FOTO SLIDER
         *
         * Tambahkan nama file foto baru di daftar ini.
         * Foto yang belum tersedia otomatis tidak ditampilkan.
         */
        $workshopSlides = [
            [
                'src' => 'images/tampilan.webp',
                'alt' => 'Tampak depan Bengkel Mobil S.2A di Palembang',
                'label' => 'WORKSHOP PROFILE / PALEMBANG',
                'title' => 'Bengkel Mobil S.2A',
            ],
           [
                'src' => 'images/bengkels2a_1.jpeg',
                'alt' => 'Area interior Bengkel Mobil S.2A',
                'label' => 'JAM OPERASIONAL',
                'title' => 'Jam Layanan Bengkel',
                'subtitle' => 'Senin – Sabtu: 08.00 – 17.00 WIB',
            ],
            [
                'src' => 'images/mekanik.png',
                'alt' => 'Mekanik sedang melakukan servis kendaraan',
                'label' => 'PROFESSIONAL SERVICE',
                'title' => 'Servis Profesional',
            ],
            [
                'src' => 'images/perawatan-mobil.jpg',
                'alt' => 'Proses perawatan kendaraan di bengkel',
                'label' => 'AUTOMOTIVE CARE',
                'title' => 'Perawatan Kendaraan',
            ],
        ];

        // Hanya menampilkan foto yang benar-benar tersedia.
        $workshopSlides = collect($workshopSlides)
            ->filter(fn ($slide) => file_exists(public_path($slide['src'])))
            ->values();

        // Siapkan data teks slider untuk digunakan oleh JavaScript.
        $slideInformation = $workshopSlides->map(function ($slide) {
            return [
                'label' => $slide['label'],
                'title' => $slide['title'],
                'subtitle' => $slide['subtitle'] ?? '',
            ];
        })->values()->all();
    @endphp

    <section class="home-hero relative overflow-hidden">

        <div class="home-hero-noise" aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 lg:pt-16 pb-12 lg:pb-16">

            <div class="home-hero-grid">

                {{-- =================================================
                     01B. HERO TEXT
                     Judul utama, deskripsi, dan tombol booking.
                ================================================== --}}

                <div class="home-hero-copy">

                    <div class="home-kicker">
                        <span class="home-kicker-dot"></span>
                        <span>Perawatan &amp; Perbaikan Kendaraan</span>
                    </div>

                    <h1 class="home-hero-title">
                        Performa prima,<br>
                        <span>perjalanan</span><br>
                        lebih tenang.
                    </h1>

                    <p class="home-hero-description">
                        {{ $setting->description }}
                        Percayakan perawatan kendaraan Anda kepada tim Bengkel S.2A dengan proses yang jelas, layanan profesional, dan estimasi biaya transparan.
                    </p>

                    <div class="home-hero-actions">

                        <a href="{{ route('public.booking') }}"
                           class="home-button home-button-primary">
                            Booking Servis
                            <span aria-hidden="true">↗</span>
                        </a>

                        <a href="#layanan"
                           class="home-button home-button-secondary">
                            Lihat Layanan
                            <span aria-hidden="true">↓</span>
                        </a>

                    </div>

                    <div class="home-hero-proof">

                        <div class="home-proof-mark">S.2A</div>

                        <div>
                            <strong>Servis terpercaya di Palembang</strong>

                            <span>
                                Mulai dari pemeriksaan hingga kendaraan siap digunakan.
                            </span>
                        </div>

                    </div>

                </div>


                {{-- =================================================
                     02. HERO IMAGE SLIDER
                     Foto bengkel berganti secara otomatis.
                ================================================== --}}

                <div class="home-hero-visual-wrap">

                    <div class="home-hero-visual">

                        {{-- IDENTITAS BENGKEL --}}
                        <div class="home-visual-topline">

                            <span>BENGKEL S.2A / AUTOMOTIVE CARE</span>

                            <span class="home-visual-year">
                                EST. / 2006
                            </span>

                        </div>


                        {{-- 02A. SLIDER FOTO --}}
                        <div
                            class="home-workshop-photo"
                            id="workshopSlider"
                            aria-label="Galeri foto Bengkel S.2A"
                            aria-roledescription="carousel"
                        >

                            @forelse ($workshopSlides as $index => $slide)

                                <div
                                    class="home-slider-slide {{ $index === 0 ? 'is-active' : '' }}"
                                    data-slide="{{ $index }}"
                                    role="group"
                                    aria-roledescription="slide"
                                    aria-label="Foto {{ $index + 1 }} dari {{ $workshopSlides->count() }}"
                                    aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                                >

                                    <img
                                        src="{{ asset($slide['src']) }}"
                                        alt="{{ $slide['alt'] }}"
                                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                        @if ($index === 0)
                                            fetchpriority="high"
                                        @endif
                                    >

                                </div>

                            @empty

                                <div class="home-slider-empty">
                                    Foto bengkel belum tersedia.
                                </div>

                            @endforelse


                            {{-- 02B. OVERLAY FOTO --}}
                            <div class="home-photo-overlay">

                                <span
                                    id="workshopSlideLabel"
                                    aria-live="polite"
                                >
                                    {{ $workshopSlides->first()['label'] ?? 'WORKSHOP PROFILE / PALEMBANG' }}
                                </span>

                                <strong id="workshopSlideTitle">
                                    {{ $workshopSlides->first()['title'] ?? 'Bengkel Mobil S.2A' }}
                                </strong>

                                <span id="workshopSlideSubtitle" class="home-photo-subtitle">
                                    {{ $workshopSlides->first()['subtitle'] ?? '' }}
                                </span>

                            </div>


                            {{-- 02C. TOMBOL NAVIGASI SLIDER --}}
                            @if ($workshopSlides->count() > 1)

                                <button
                                    type="button"
                                    class="home-slider-arrow home-slider-prev"
                                    id="workshopPrev"
                                    aria-label="Foto sebelumnya"
                                >
                                    &#8592;
                                </button>

                                <button
                                    type="button"
                                    class="home-slider-arrow home-slider-next"
                                    id="workshopNext"
                                    aria-label="Foto berikutnya"
                                >
                                    &#8594;
                                </button>

                            @endif


                            {{-- 02D. INDIKATOR SLIDER --}}
                            @if ($workshopSlides->count() > 1)

                                <div
                                    class="home-slider-dots"
                                    aria-label="Pilih foto bengkel"
                                >

                                    @foreach ($workshopSlides as $index => $slide)

                                        <button
                                            type="button"
                                            class="home-slider-dot {{ $index === 0 ? 'is-active' : '' }}"
                                            data-slide-to="{{ $index }}"
                                            aria-label="Tampilkan foto {{ $index + 1 }}"
                                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                        ></button>

                                    @endforeach

                                </div>

                            @endif

                        </div>


                        {{-- 02E. CAPTION FOTO --}}
                        <div class="home-visual-caption">

                            <span class="home-live-indicator"></span>

                            <span>
                                PROFESSIONAL WORKSHOP · CUSTOMER FIRST
                            </span>

                        </div>

                        <span class="home-visual-side-label">
                            S.2A / SERVICE
                        </span>

                    </div>


                    {{-- =================================================
                         03. VEHICLE TRACKING PANEL
                         Form pengecekan status booking pelanggan.
                    ================================================== --}}

                    <div class="home-track-panel">

                        <div class="home-track-heading">

                            <div>

                                <span class="home-mini-label">
                                    CUSTOMER PORTAL
                                </span>

                                <h2>Lacak servis kendaraan</h2>

                            </div>

                            <span class="home-track-icon" aria-hidden="true">
                                ↗
                            </span>

                        </div>

                        <p>
                            Ketahui perkembangan pemeriksaan dan pengerjaan kendaraan Anda.
                        </p>

                        <form
                            action="{{ route('public.track') }}"
                            method="GET"
                            class="home-track-form"
                        >

                            <label for="home-track-q">
                                Kode booking / nomor polisi
                            </label>

                            <div class="home-track-fields">

                                <input
                                    id="home-track-q"
                                    type="text"
                                    name="q"
                                    placeholder="Contoh: BG-0000-MN"
                                    required
                                    class="home-track-input"
                                >

                                <button
                                    type="submit"
                                    class="home-track-submit"
                                >
                                    Cek Status
                                    <span aria-hidden="true">→</span>
                                </button>

                            </div>

                        </form>

                        <div class="home-track-bottom">

                            <span>{{ $setting->operating_hours }}</span>

                            <a
                                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Butuh bantuan? WhatsApp kami
                            </a>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 04. WORKSHOP HIGHLIGHTS
                 Informasi keunggulan dan statistik bengkel.
            ================================================== --}}

            <div class="home-highlights">

                <div class="home-highlight">

                    <span class="home-highlight-number">
                        {{ number_format($completedCount + 1000) }}<small>+</small>
                    </span>

                    <span>
                        Unit selesai<br>ditangani
                    </span>

                </div>

                <div class="home-highlight">

                    <span class="home-highlight-number">
                        100<small>%</small>
                    </span>

                    <span>
                        Transparansi<br>estimasi biaya
                    </span>

                </div>

                <div class="home-highlight">

                    <span class="home-highlight-number">SOP</span>

                    <span>
                        Standar pengerjaan<br>mekanik
                    </span>

                </div>

                <div class="home-highlight-note">

                    <span>01 / KOMITMEN KAMI</span>

                    <strong>
                        Perhatian pada detail.<br>
                        Hasil untuk jangka panjang.
                    </strong>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         05. HOMEPAGE - SERVICE PREVIEW
         Daftar layanan tetap mengambil data dari database.
    ====================================================== --}}

    <section id="layanan" class="home-services-section scroll-mt-24">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">

            <div class="home-section-intro">

                <div>

                    <span class="home-section-kicker">
                        02 / LAYANAN BENGKEL
                    </span>

                    <h2>
                        Layanan lengkap untuk<br>
                        <span>kendaraan andalan.</span>
                    </h2>

                </div>

                <div class="home-section-aside">

                    <span class="home-aside-rule"></span>

                    <p>
                        Pilih perawatan sesuai kebutuhan kendaraan.
                        Estimasi harga menjadi gambaran awal dan biaya akhir
                        akan dikonfirmasi setelah pemeriksaan.
                    </p>

                    <a href="{{ route('public.booking') }}">
                        Jadwalkan servis
                        <span aria-hidden="true">↗</span>
                    </a>

                </div>

            </div>

            <div class="home-service-grid">

                @forelse ($services as $service)

                    <article class="home-service-card">

                        <div class="home-service-card-top">

                            <span class="home-service-number">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="home-service-category">
                                {{ $service->category }}
                            </span>

                        </div>

                        <div class="home-service-symbol" aria-hidden="true">

                            @if (str_contains(strtolower($service->name), 'oli'))

                                <svg viewBox="0 0 48 48" fill="none">
                                    <path d="M10 17h20l7 7v13H10V17Z"
                                          stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M16 17v-5h12v5M30 24h7M17 27h10"
                                          stroke="currentColor" stroke-width="1.8"
                                          stroke-linecap="round"/>
                                    <path d="M24 31c0 2-1.5 3.5-3.5 3.5S17 33 17 31c0-1.5 3.5-5 3.5-5s3.5 5 3.5 5Z"
                                          fill="#D9381E"/>
                                </svg>

                            @elseif (str_contains(strtolower($service->name), 'rem'))

                                <svg viewBox="0 0 48 48" fill="none">
                                    <circle cx="24" cy="24" r="15"
                                            stroke="currentColor" stroke-width="1.8"/>
                                    <circle cx="24" cy="24" r="7"
                                            stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M24 9v8M39 24h-8M24 39v-8M9 24h8"
                                          stroke="#D9381E" stroke-width="2"
                                          stroke-linecap="round"/>
                                </svg>

                            @elseif (
                                str_contains(strtolower($service->name), 'diagnosa')
                                || str_contains(strtolower($service->name), 'diagnosis')
                            )

                                <svg viewBox="0 0 48 48" fill="none">
                                    <rect x="10" y="9" width="28" height="30" rx="3"
                                          stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M16 18h16M16 24h6M16 30h10"
                                          stroke="currentColor" stroke-width="1.8"
                                          stroke-linecap="round"/>
                                    <circle cx="32" cy="30" r="4" fill="#D9381E"/>
                                </svg>

                            @else

                                <svg viewBox="0 0 48 48" fill="none">
                                    <path d="M8 28 12 17h24l4 11v9H8v-9Z"
                                          stroke="currentColor" stroke-width="1.8"
                                          stroke-linejoin="round"/>
                                    <path d="m15 17 3-6h12l3 6M8 28h32"
                                          stroke="currentColor" stroke-width="1.8"
                                          stroke-linecap="round"/>
                                    <circle cx="15" cy="34" r="3" fill="#D9381E"/>
                                    <circle cx="33" cy="34" r="3" fill="#D9381E"/>
                                </svg>

                            @endif

                        </div>

                        <div class="home-service-content">

                            <span class="home-service-duration">
                                {{ $service->estimated_duration }}
                            </span>

                            <h3>{{ $service->name }}</h3>

                            <p>{{ $service->description }}</p>

                        </div>

                        <div class="home-service-footer">

                            <div>

                                <span>ESTIMASI MULAI</span>

                                <strong>
                                    Rp {{ number_format($service->estimated_price, 0, ',', '.') }}
                                </strong>

                            </div>

                            <a
                                href="{{ route('public.booking', ['service_id' => $service->id]) }}"
                                aria-label="Pilih layanan {{ $service->name }}"
                            >
                                Pilih
                                <span aria-hidden="true">↗</span>
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="home-services-empty">

                        <span class="home-section-kicker">
                            INFORMASI LAYANAN
                        </span>

                        <h3>Daftar layanan sedang diperbarui.</h3>

                        <p>
                            Silakan hubungi bengkel untuk mendapatkan
                            informasi layanan dan estimasi biaya terbaru.
                        </p>

                        <a
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Hubungi bengkel ↗
                        </a>

                    </div>

                @endforelse

            </div>

        </div>

    </section>


    {{-- =====================================================
         06. HOMEPAGE - WORKSHOP PROCESS
         Tahapan booking hingga pembayaran servis.
    ====================================================== --}}

    <section class="home-process-section">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">

            @php
                $steps = [
                    [
                        'num' => '01',
                        'title' => 'Booking jadwal',
                        'desc' => 'Pilih layanan dan jadwal kedatangan melalui website agar kunjungan lebih terencana.'
                    ],
                    [
                        'num' => '02',
                        'title' => 'Pemeriksaan kendaraan',
                        'desc' => 'Mekanik memeriksa kondisi kendaraan dan menyampaikan estimasi biaya sebelum pengerjaan.'
                    ],
                    [
                        'num' => '03',
                        'title' => 'Proses pengerjaan',
                        'desc' => 'Servis dilakukan sesuai kebutuhan dan standar kerja. Pantau progres melalui fitur Cek Status.'
                    ],
                    [
                        'num' => '04',
                        'title' => 'Selesai & pembayaran',
                        'desc' => 'Setelah pengerjaan selesai, lakukan pembayaran dan terima rincian servis kendaraan.'
                    ],
                ];
            @endphp

            <div class="home-process-heading">

                <div>

                    <span class="home-section-kicker">
                        03 / PROSES SERVIS
                    </span>

                    <h2>
                        Lebih mudah dari<br>
                        <span>awal hingga selesai.</span>
                    </h2>

                </div>

                <p>
                    Kami mengutamakan proses yang terarah dan komunikasi
                    yang jelas, sehingga Anda mengetahui tahapan
                    perawatan kendaraan.
                </p>

            </div>

            <div class="home-process-grid">

                @foreach ($steps as $step)

                    <article class="home-process-card">

                        <span class="home-process-number">
                            {{ $step['num'] }}
                        </span>

                        <span class="home-process-line"></span>

                        <h3>{{ $step['title'] }}</h3>

                        <p>{{ $step['desc'] }}</p>

                    </article>

                @endforeach

            </div>

            {{-- 06A. BOTTOM CALL TO ACTION --}}
            <div class="home-bottom-cta">

                <div>

                    <span>SIAP MERAWAT KENDARAAN ANDA?</span>

                    <h3>Jadwalkan servis sekarang.</h3>

                </div>

                <a
                    href="{{ route('public.booking') }}"
                    class="home-button home-button-primary"
                >
                    Booking Servis
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </div>

    </section>


    {{-- =====================================================
         07. JAVASCRIPT - AUTOMATIC IMAGE SLIDER
         Pergantian foto otomatis setiap 4 detik.
         Tombol panah dan indikator juga dapat digunakan.
    ====================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const slider = document.getElementById('workshopSlider');

            if (!slider) return;

            const slides = Array.from(
                slider.querySelectorAll('.home-slider-slide')
            );

            const dots = Array.from(
                slider.querySelectorAll('.home-slider-dot')
            );

            const previousButton = document.getElementById('workshopPrev');
            const nextButton = document.getElementById('workshopNext');

            const slideLabel = document.getElementById('workshopSlideLabel');
            const slideTitle = document.getElementById('workshopSlideTitle');
            const slideSubtitle = document.getElementById('workshopSlideSubtitle');

            if (slides.length <= 1) return;

            // Data label dan keterangan foto yang sedang aktif.
            const slideInformation = @json($slideInformation);

            let currentIndex = 0;
            let sliderInterval = null;

            // Durasi perpindahan foto: 4 detik.
            const slideDuration = 4000;

            // Mengaktifkan foto sesuai index.
            function showSlide(index) {

                currentIndex = (index + slides.length) % slides.length;

                slides.forEach((slide, i) => {

                    const isActive = i === currentIndex;

                    slide.classList.toggle('is-active', isActive);

                    slide.setAttribute(
                        'aria-hidden',
                        isActive ? 'false' : 'true'
                    );

                });

                // Mengaktifkan indikator yang sesuai.
                dots.forEach((dot, i) => {

                    const isActive = i === currentIndex;

                    dot.classList.toggle('is-active', isActive);

                    dot.setAttribute(
                        'aria-current',
                        isActive ? 'true' : 'false'
                    );

                });

                // Mengganti tulisan sesuai foto.
                if (slideInformation[currentIndex]) {

                    slideLabel.textContent =
                        slideInformation[currentIndex].label;

                    slideTitle.textContent =
                        slideInformation[currentIndex].title;

                    // Mengganti keterangan tambahan, misalnya jam operasional.
                    if (slideSubtitle) {
                        slideSubtitle.textContent =
                            slideInformation[currentIndex].subtitle || '';
                    }

                }

            }

            // Menghentikan interval sebelumnya.
            function stopAutoSlide() {

                if (sliderInterval) {

                    clearInterval(sliderInterval);

                    sliderInterval = null;

                }

            }

            // Menjalankan pergantian otomatis.
            function startAutoSlide() {

                stopAutoSlide();

                sliderInterval = setInterval(function () {

                    showSlide(currentIndex + 1);

                }, slideDuration);

            }

            // Tombol foto sebelumnya.
            if (previousButton) {

                previousButton.addEventListener('click', function () {

                    showSlide(currentIndex - 1);

                    startAutoSlide();

                });

            }

            // Tombol foto berikutnya.
            if (nextButton) {

                nextButton.addEventListener('click', function () {

                    showSlide(currentIndex + 1);

                    startAutoSlide();

                });

            }

            // Tombol indikator foto.
            dots.forEach((dot, index) => {

                dot.addEventListener('click', function () {

                    showSlide(index);

                    startAutoSlide();

                });

            });

            // Berhenti sementara saat mouse berada di atas slider.
            slider.addEventListener('mouseenter', stopAutoSlide);

            slider.addEventListener('mouseleave', startAutoSlide);

            // Mendukung keyboard: panah kiri dan kanan.
            slider.addEventListener('keydown', function (event) {

                if (event.key === 'ArrowLeft') {

                    showSlide(currentIndex - 1);

                    startAutoSlide();

                }

                if (event.key === 'ArrowRight') {

                    showSlide(currentIndex + 1);

                    startAutoSlide();

                }

            });

            // Menghentikan autoplay jika pengguna memilih reduced motion.
            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            );

            if (!reducedMotion.matches) {

                startAutoSlide();

            }

            reducedMotion.addEventListener('change', function (event) {

                if (event.matches) {

                    stopAutoSlide();

                } else {

                    startAutoSlide();

                }

            });

            // Menghentikan autoplay ketika tab tidak aktif.
            document.addEventListener('visibilitychange', function () {

                if (document.hidden) {

                    stopAutoSlide();

                } else if (!reducedMotion.matches) {

                    startAutoSlide();

                }

            });

        });
    </script>

@endsection
