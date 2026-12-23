@extends('layouts.public')

@section('title', 'Booking Berhasil — ' . $order->booking_code)

@section('content')
<section class="py-14 lg:py-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border-2 border-[#141517] shadow-[6px_6px_0px_#141517] p-7 sm:p-9 text-center space-y-6">
            <div class="w-14 h-14 bg-emerald-600 text-white flex items-center justify-center mx-auto">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>

            <div>
                <span class="font-mono text-xs font-semibold uppercase tracking-widest text-emerald-700">Booking Diterima</span>
                <h1 class="font-display text-3xl font-bold text-[#141517] mt-1">Jadwal Servis Terdaftar</h1>
                <p class="text-sm text-[#5C6066] mt-2">Simpan kode booking di bawah ini untuk memantau status pengerjaan kendaraan Anda.</p>
            </div>

            <div class="py-4 px-6 bg-[#F4F2ED] border border-[#141517]/20 inline-block">
                <span class="font-mono text-[10px] uppercase tracking-widest text-[#5C6066] block">Kode Booking Anda</span>
                <span class="font-mono text-2xl sm:text-3xl font-bold text-[#D9381E] tracking-wider">{{ $order->booking_code }}</span>
            </div>

            <div class="text-left bg-[#F4F2ED] border border-[#141517]/15 p-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><span class="text-[#5C6066]">Pelanggan</span><span class="font-semibold text-[#141517] text-right">{{ $order->customer->name }} ({{ $order->customer->phone }})</span></div>
                <div class="flex justify-between gap-4"><span class="text-[#5C6066]">Kendaraan</span><span class="font-semibold text-[#141517] text-right">{{ $order->vehicle->full_name }} — <span class="font-mono">{{ $order->vehicle->plate_number }}</span></span></div>
                <div class="flex justify-between gap-4"><span class="text-[#5C6066]">Jadwal Datang</span><span class="font-mono font-semibold text-[#141517] text-right">{{ $order->scheduled_date->translatedFormat('d F Y') }}, {{ $order->scheduled_time }} WIB</span></div>
                <div class="flex justify-between gap-4"><span class="text-[#5C6066]">Layanan</span><span class="font-semibold text-[#141517] text-right">{{ $order->service->name ?? 'Pemeriksaan Umum' }}</span></div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <a href="{{ route('public.track', ['q' => $order->booking_code]) }}" class="flex-1 py-3.5 bg-[#D9381E] hover:bg-[#B82D16] text-white font-semibold text-xs uppercase tracking-wider transition-colors">
                    Pantau Status Servis
                </a>
                @php
                    $waText = urlencode("Halo {$setting->name}, saya sudah booking servis online dengan kode *{$order->booking_code}* untuk mobil {$order->vehicle->full_name} ({$order->vehicle->plate_number}) pada {$order->scheduled_date->format('d/m/Y')} jam {$order->scheduled_time}.");
                @endphp
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}?text={{ $waText }}" target="_blank" class="flex-1 py-3.5 border border-[#141517] bg-white hover:bg-[#141517] hover:text-white text-[#141517] font-semibold text-xs uppercase tracking-wider transition-colors">
                    Konfirmasi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
