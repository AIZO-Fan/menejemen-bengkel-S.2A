
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- =========================================
         01. HTML METADATA & PAGE CONFIGURATION
    ========================================== -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F4F2ED">

    <title>@yield('title', $setting->name ?? 'Bengkel Mobil') — {{ $setting->tagline ?? 'Servis & Perawatan Kendaraan' }}</title>

    <!-- =========================================
         02. GOOGLE FONTS INTEGRATION
    ========================================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- =========================================
         03. VITE ASSET INTEGRATION
         Frontend CSS & JavaScript
    ========================================== -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F2ED] text-[#141517] antialiased selection:bg-[#D9381E] selection:text-white min-h-screen flex flex-col">

    <!-- =========================================
         04. ACCESSIBILITY - SKIP NAVIGATION
         Memungkinkan pengguna langsung menuju konten utama.
    ========================================== -->
    <a href="#konten-utama" class="public-skip-link">
        Lewati ke konten utama
    </a>

    <!-- =========================================
         05. TOP WORKSHOP INFORMATION BAR
         Informasi jam operasional, alamat, dan WhatsApp.
    ========================================== -->
    <div class="public-topbar bg-[#141517] text-[#D8D4CB] text-xs border-b border-[#2A2C30]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-10 flex flex-wrap items-center justify-between gap-x-5 gap-y-2 py-2">

            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <span class="public-topbar-label font-mono text-[10px] sm:text-[11px] tracking-wide uppercase text-white/90">
                    {{ $setting->operating_hours }}
                </span>

                <span class="hidden sm:inline text-white/25">|</span>

                <span class="hidden sm:inline min-w-0 truncate text-[#A3A098]">
                    {{ $setting->address }}
                </span>
            </div>

            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="public-topbar-whatsapp shrink-0 inline-flex items-center gap-2 font-mono text-[10px] sm:text-[11px] text-[#F2A23A] hover:text-white transition-colors">
                <span>WhatsApp</span>
                <span class="text-white/35">·</span>
                <span>{{ $setting->whatsapp }}</span>
                <span aria-hidden="true">↗</span>
            </a>

        </div>
    </div>

    <!-- =========================================
         06. MAIN HEADER & BRANDING
         Header sticky, logo bengkel, dan identitas website.
    ========================================== -->
    <header class="public-site-header sticky top-0 z-50 bg-[#F4F2ED]/95 backdrop-blur-md border-b border-[#141517]/12">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between min-h-[76px] gap-5">

                <!-- Workshop Brand Identity -->
                <a href="{{ route('public.home') }}" class="public-brand flex items-center gap-3.5 group shrink-0" aria-label="{{ $setting->name }} — Beranda">

                    <span class="public-brand-mark w-10 h-10 bg-[#141517] text-white flex items-center justify-center font-mono font-bold text-sm tracking-tighter group-hover:bg-[#D9381E] transition-colors">
                        {{ strtoupper(mb_substr($setting->name, 0, 2)) }}
                    </span>

                    <span class="block">
                        <span class="font-display text-lg font-bold tracking-tight text-[#141517] block leading-none">
                            {{ $setting->name }}
                        </span>

                        <span class="font-mono text-[9px] sm:text-[10px] uppercase tracking-[0.19em] text-[#77756F] block mt-1.5">
                            Bengkel Mobil Terpercaya di Palembang
                        </span>
                    </span>

                </a>

                <!-- =========================================
                     07. DESKTOP NAVIGATION MENU
                     Navigasi utama dan indikator halaman aktif.
                ========================================== -->
                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 lg:gap-8 text-[13px] font-semibold">

                    <a href="{{ route('public.home') }}" @class(['public-nav-link transition-colors', 'is-active' => request()->routeIs('public.home'), 'text-[#4A4D52] hover:text-[#141517]' => !request()->routeIs('public.home')])>
                        Beranda
                    </a>

                    <a href="{{ route('public.home') }}#layanan" class="public-nav-link text-[#4A4D52] hover:text-[#141517] transition-colors">
                        Daftar Layanan
                    </a>

                    <a href="{{ route('public.track') }}" @class(['public-nav-link transition-colors', 'is-active' => request()->routeIs('public.track'), 'text-[#4A4D52] hover:text-[#141517]' => !request()->routeIs('public.track')])>
                        Cek Status
                    </a>

                    <a href="{{ route('public.home') }}#kontak" class="public-nav-link text-[#4A4D52] hover:text-[#141517] transition-colors">
                        Lokasi
                    </a>

                </nav>

                <!-- =========================================
                     08. AUTHENTICATION & BOOKING ACTIONS
                     Tombol dashboard, login, dan booking servis.
                ========================================== -->
                <div class="hidden md:flex items-center gap-2.5 shrink-0">

                    @auth
                        <a href="{{ route('dashboard.index') }}" class="public-button public-button-outline px-4 py-3 border border-[#141517]/25 bg-white text-[#141517] text-[11px] font-bold tracking-wide uppercase transition-all">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="public-button public-button-outline px-4 py-3 border border-[#141517]/25 bg-white text-[#141517] text-[11px] font-bold tracking-wide uppercase transition-all">
                            Masuk Staf
                        </a>
                    @endauth

                    <a href="{{ route('public.booking') }}" class="public-button public-button-primary px-5 py-3 bg-[#D9381E] text-white font-bold text-[11px] tracking-wide uppercase transition-all">
                        Booking Servis <span aria-hidden="true" class="ml-1">↓</span>
                    </a>

                </div>

                <!-- =========================================
                     09. MOBILE NAVIGATION TOGGLE
                     Tombol hamburger dan close menggunakan app.js.
                ========================================== -->
                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                    class="public-mobile-toggle md:hidden p-2.5 border border-[#141517]/20 bg-white text-[#141517] hover:bg-[#141517] hover:text-white transition-colors"
                >

                    <!-- Open Menu Icon -->
                    <svg data-menu-open-icon class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <!-- Close Menu Icon -->
                    <svg data-menu-close-icon class="hidden w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                    </svg>

                </button>

            </div>

            <!-- =========================================
                 10. RESPONSIVE MOBILE NAVIGATION MENU
                 Menu navigasi untuk perangkat mobile.
            ========================================== -->
            <div id="mobile-menu" class="public-mobile-menu hidden md:hidden border-t border-[#141517]/12 py-3">

                <nav aria-label="Navigasi seluler" class="grid gap-1">

                    <a href="{{ route('public.home') }}" class="public-mobile-link">
                        Beranda
                    </a>

                    <a href="{{ route('public.home') }}#layanan" class="public-mobile-link">
                        Daftar Layanan
                    </a>

                    <a href="{{ route('public.track') }}" class="public-mobile-link">
                        Cek Status Servis
                    </a>

                    <a href="{{ route('public.home') }}#kontak" class="public-mobile-link">
                        Lokasi Bengkel
                    </a>

                    <a href="{{ route('public.booking') }}" class="public-mobile-link public-mobile-link-primary mt-2">
                        Booking Servis Online <span aria-hidden="true">↗</span>
                    </a>

                    <a href="{{ auth()->check() ? route('dashboard.index') : route('login') }}" class="public-mobile-link public-mobile-link-outline mt-1">
                        {{ auth()->check() ? 'Dashboard Pemilik' : 'Masuk Staf / Pemilik' }}
                    </a>

                </nav>
            </div>

        </div>
    </header>

    <!-- =========================================
         11. MAIN CONTENT AREA
         Area untuk menampilkan konten setiap halaman.
    ========================================== -->
    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>

    <!-- =========================================
         12. PUBLIC WEBSITE FOOTER
         Informasi bengkel, alamat, dan konsultasi.
    ========================================== -->
    <footer id="kontak" class="public-footer bg-[#141517] text-[#D8D4CB] border-t border-[#141517]">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-9 lg:gap-12 pb-10 border-b border-white/12">

                <!-- Workshop Description -->
                <div class="md:col-span-5">

                    <div class="flex items-center gap-3 mb-5">

                        <span class="public-footer-brand-mark w-9 h-9 bg-[#D9381E] text-white flex items-center justify-center font-mono font-bold text-xs">
                            {{ strtoupper(mb_substr($setting->name, 0, 2)) }}
                        </span>

                        <span class="font-display text-lg font-bold text-white tracking-tight">
                            {{ $setting->name }}
                        </span>

                    </div>

                    <p class="text-sm text-[#A3A098] leading-7 max-w-md">
                        {{ $setting->description }}
                    </p>

                </div>

                <!-- Workshop Address & Operating Hours -->
                <div class="md:col-span-4">

                    <h2 class="font-mono text-[10px] uppercase tracking-[0.2em] text-white/55 mb-4">
                        Alamat &amp; Jam Buka
                    </h2>

                    <ul class="space-y-3 text-sm text-[#D8D4CB]">

                        <li class="leading-6">
                            {{ $setting->address }}
                        </li>

                        <li class="font-mono text-[11px] text-white">
                            {{ $setting->operating_hours }}
                        </li>

                        <li class="font-mono text-[11px] text-[#A3A098]">
                            WhatsApp: {{ $setting->whatsapp }}
                        </li>

                    </ul>
                </div>

                <!-- =========================================
                     13. FOOTER CALL TO ACTION
                     Tombol konsultasi langsung melalui WhatsApp.
                ========================================== -->
                <div class="md:col-span-3">

                    <h2 class="font-mono text-[10px] uppercase tracking-[0.2em] text-white/55 mb-4">
                        Konsultasi Langsung
                    </h2>

                    <p class="text-sm text-[#A3A098] leading-6 mb-5">
                        Tanya estimasi atau jadwal kosong langsung ke meja penerima servis kami.
                    </p>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="public-footer-cta inline-flex items-center gap-2 px-4 py-3 bg-white text-[#141517] hover:bg-[#D9381E] hover:text-white text-[11px] font-bold uppercase tracking-wider transition-colors">
                        Chat WhatsApp <span aria-hidden="true">↓</span>
                    </a>

                </div>

            </div>

            <!-- =========================================
                 14. FOOTER COPYRIGHT & SYSTEM INFORMATION
            ========================================== -->
            <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 font-mono text-[10px] tracking-wide text-[#7A7872]">

                <p>
                    &copy; {{ date('Y') }} {{ $setting->name }}. Hak Cipta Dilindungi.
                </p>

                <p>
                    Sistem Operasional Bengkel
                </p>

            </div>

        </div>
    </footer>

</body>
</html>
