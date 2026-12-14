<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $setting->name ?? 'Bengkel Mobil') — {{ $setting->tagline ?? 'Servis & Perawatan Kendaraan' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F2ED] text-[#141517] antialiased selection:bg-[#D9381E] selection:text-white min-h-screen flex flex-col">

    <!-- Top Workshop Info Strip -->
    <div class="bg-[#141517] text-[#D8D4CB] text-xs border-b border-[#2A2C30]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 truncate">
                <span class="font-mono text-[11px] tracking-wide uppercase text-white/90 truncate">{{ $setting->operating_hours }}</span>
                <span class="hidden md:inline text-white/25">|</span>
                <span class="hidden md:inline truncate text-[#A3A098]">{{ $setting->address }}</span>
            </div>
            <div class="flex items-center gap-4 shrink-0 font-mono text-[11px]">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" class="text-[#F59E0B] hover:underline font-medium">WhatsApp: {{ $setting->whatsapp }}</a>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-[#F4F2ED]/95 backdrop-blur-sm border-b border-[#141517]/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                <a href="{{ route('public.home') }}" class="flex items-center gap-3.5 group">
                    <div class="w-9 h-9 bg-[#141517] text-white flex items-center justify-center font-mono font-bold text-sm tracking-tighter group-hover:bg-[#D9381E] transition-colors">
                        {{ strtoupper(mb_substr($setting->name, 0, 2)) }}
                    </div>
                    <div>
                        <span class="font-display text-lg font-bold tracking-tight text-[#141517] block leading-none">{{ $setting->name }}</span>
                        <span class="font-mono text-[10px] uppercase tracking-widest text-[#5C6066] block mt-1">Workshop &amp; Service Bay</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('public.home') }}" class="transition-colors {{ request()->routeIs('public.home') ? 'text-[#D9381E] font-semibold' : 'text-[#4A4D52] hover:text-[#141517]' }}">Beranda</a>
                    <a href="{{ route('public.home') }}#layanan" class="text-[#4A4D52] hover:text-[#141517] transition-colors">Daftar Layanan</a>
                    <a href="{{ route('public.track') }}" class="transition-colors {{ request()->routeIs('public.track') ? 'text-[#D9381E] font-semibold' : 'text-[#4A4D52] hover:text-[#141517]' }}">Cek Status</a>
                    <a href="{{ route('public.home') }}#kontak" class="text-[#4A4D52] hover:text-[#141517] transition-colors">Lokasi</a>
                </nav>

                <div class="hidden md:flex items-center gap-2.5">
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="px-4 py-2 border border-[#141517]/25 bg-white hover:border-[#141517] text-[#141517] text-xs font-semibold tracking-wide uppercase transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 border border-[#141517]/25 bg-white hover:border-[#141517] text-[#141517] text-xs font-semibold tracking-wide uppercase transition-colors">
                            Masuk Staf
                        </a>
                    @endauth
                    <a href="{{ route('public.booking') }}" class="px-5 py-2 bg-[#D9381E] hover:bg-[#B82D16] text-white font-semibold text-xs tracking-wide uppercase transition-colors">
                        Booking Servis
                    </a>
                </div>

                <!-- Mobile menu button -->
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 border border-[#141517]/20 bg-white text-[#141517]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- Mobile menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 space-y-2 border-t border-[#141517]/15 pt-3">
                <a href="{{ route('public.home') }}" class="block px-3 py-2 text-sm font-medium text-[#141517] hover:bg-white">Beranda</a>
                <a href="{{ route('public.home') }}#layanan" class="block px-3 py-2 text-sm font-medium text-[#141517] hover:bg-white">Daftar Layanan</a>
                <a href="{{ route('public.track') }}" class="block px-3 py-2 text-sm font-medium text-[#141517] hover:bg-white">Cek Status Servis</a>
                <a href="{{ route('public.booking') }}" class="block px-3 py-2.5 bg-[#D9381E] text-white text-xs font-bold uppercase tracking-wider text-center">Booking Servis Online</a>
                <a href="{{ auth()->check() ? route('dashboard.index') : route('login') }}" class="block px-3 py-2.5 border border-[#141517]/25 bg-white text-center text-xs font-bold uppercase tracking-wider text-[#141517]">
                    {{ auth()->check() ? 'Dashboard Pemilik' : 'Masuk Staf / Pemilik' }}
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="kontak" class="bg-[#141517] text-[#D8D4CB] border-t border-[#141517]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/12">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-[#D9381E] text-white flex items-center justify-center font-mono font-bold text-xs">
                            {{ strtoupper(mb_substr($setting->name, 0, 2)) }}
                        </div>
                        <span class="font-display text-lg font-bold text-white tracking-tight">{{ $setting->name }}</span>
                    </div>
                    <p class="text-sm text-[#A3A098] leading-relaxed max-w-md">{{ $setting->description }}</p>
                </div>

                <div class="md:col-span-4">
                    <h4 class="font-mono text-[11px] uppercase tracking-widest text-white/60 mb-4">Alamat &amp; Jam Buka</h4>
                    <ul class="space-y-2.5 text-sm text-[#D8D4CB]">
                        <li>{{ $setting->address }}</li>
                        <li class="font-mono text-xs text-white">{{ $setting->operating_hours }}</li>
                        <li class="font-mono text-xs text-[#A3A098]">WhatsApp: {{ $setting->whatsapp }}</li>
                    </ul>
                </div>

                <div class="md:col-span-3">
                    <h4 class="font-mono text-[11px] uppercase tracking-widest text-white/60 mb-4">Konsultasi Langsung</h4>
                    <p class="text-sm text-[#A3A098] mb-4">Tanya estimasi atau jadwal kosong langsung ke meja penerima servis kami.</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-[#141517] hover:bg-[#D9381E] hover:text-white text-xs font-bold uppercase tracking-wider transition-colors">
                        Chat WhatsApp &rarr;
                    </a>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-mono text-[11px] text-[#7A7872]">
                <p>&copy; {{ date('Y') }} {{ $setting->name }}. Hak Cipta Dilindungi.</p>
                <p>Sistem Operasional Bengkel</p>
            </div>
        </div>
    </footer>

</body>
</html>
