<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Staf — {{ $setting->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F2ED] text-[#141517] antialiased selection:bg-[#D9381E] selection:text-white min-h-screen flex flex-col justify-between">

    <!-- Top Strip -->
    <div class="border-b border-[#141517]/15 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
            <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                <div class="w-8 h-8 bg-[#141517] text-white flex items-center justify-center font-mono font-bold text-xs group-hover:bg-[#D9381E] transition-colors">
                    {{ strtoupper(mb_substr($setting->name, 0, 2)) }}
                </div>
                <span class="font-display text-base font-bold tracking-tight text-[#141517]">{{ $setting->name }}</span>
            </a>
            <a href="{{ route('public.home') }}" class="font-mono text-xs text-[#5C6066] hover:text-[#141517] transition-colors">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Login Card -->
    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md bg-white border-2 border-[#141517] shadow-[6px_6px_0px_#141517]">
            <div class="bg-[#141517] text-white px-6 py-3.5 flex items-center justify-between">
                <span class="font-mono text-xs uppercase tracking-widest">Portal Staf &amp; Pemilik</span>
                <span class="font-mono text-[11px] text-[#A3A098]">AUTH // 01</span>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                <div>
                    <h1 class="font-display text-2xl font-bold text-[#141517] tracking-tight">Masuk ke Sistem Bengkel</h1>
                    <p class="text-sm text-[#5C6066] mt-1">Kelola antrean servis, data kendaraan, pembayaran, dan laporan harian.</p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 bg-red-50 border-l-4 border-[#D9381E] text-[#991B1B] text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block font-mono text-[11px] uppercase tracking-wider text-[#5C6066] mb-1.5">Email Pemilik / Staf</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', 'owner@apexgarage.id') }}"
                            required
                            autofocus
                            class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] font-mono text-sm focus:outline-none focus:border-[#141517] focus:bg-white transition-colors"
                        >
                    </div>

                    <div>
                        <label for="password" class="block font-mono text-[11px] uppercase tracking-wider text-[#5C6066] mb-1.5">Kata Sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full px-3.5 py-2.5 bg-[#F4F2ED] border border-[#141517]/25 text-[#141517] text-sm focus:outline-none focus:border-[#141517] focus:bg-white transition-colors"
                        >
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-[#4A4D52] cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 accent-[#D9381E] border-[#141517]/30">
                            Ingat sesi masuk
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-[#D9381E] hover:bg-[#B82D16] text-white font-semibold text-xs uppercase tracking-widest transition-colors cursor-pointer">
                        Masuk Dashboard &rarr;
                    </button>
                </form>

                <div class="p-4 bg-[#F4F2ED] border border-[#141517]/15 text-xs text-[#4A4D52] space-y-1">
                    <p class="font-mono text-[10px] uppercase tracking-widest text-[#5C6066] font-semibold">Akun Demo</p>
                    <p>Email: <code class="font-mono font-semibold text-[#141517]">owner@apexgarage.id</code></p>
                    <p>Password: <code class="font-mono font-semibold text-[#141517]">password</code></p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Strip -->
    <footer class="border-t border-[#141517]/15 py-4 px-4 text-center font-mono text-[11px] text-[#5C6066]">
        &copy; {{ date('Y') }} {{ $setting->name }} &mdash; Sistem Operasional Bengkel
    </footer>
</body>
</html>
