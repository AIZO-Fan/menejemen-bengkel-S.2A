@extends('layouts.public')

@section('title', 'Cek Status Servis Kendaraan')

@section('content')
<section class="py-12 lg:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="max-w-2xl">
            <span class="font-mono text-xs uppercase tracking-widest text-[#D9381E] block">Work Order // Pelacakan</span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-[#141517] tracking-tight mt-2">Cek Status Servis Kendaraan</h1>
            <p class="text-[#5C6066] text-sm mt-2">Masukkan Kode Booking (contoh: <code class="font-mono text-[#141517] bg-white px-1.5 py-0.5 border border-[#141517]/15">BKL-261213-M2N3</code>) atau Nomor Polisi kendaraan Anda.</p>

            <form action="{{ route('public.track') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ $query }}" placeholder="Kode Booking atau Plat Nomor..." class="flex-1 px-4 py-3 bg-white border-2 border-[#141517] text-[#141517] placeholder-[#8C8F94] font-mono uppercase focus:outline-none text-sm" required>
                <button type="submit" class="px-7 py-3 bg-[#D9381E] hover:bg-[#B82D16] text-white font-semibold text-xs uppercase tracking-widest cursor-pointer transition-colors">
                    Cari Status
                </button>
            </form>
        </div>

        @if ($query !== '')
            @forelse ($orders as $order)
                @php
                    $flow = ['menunggu', 'diperiksa', 'dikerjakan', 'selesai', 'diambil'];
                    $currentIdx = array_search($order->status, $flow);
                @endphp
                <div class="bg-white border-2 border-[#141517] shadow-[6px_6px_0px_#141517] p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#141517]/15 pb-5">
                        <div>
                            <span class="font-mono text-[11px] uppercase tracking-wider text-[#5C6066]">Kode Booking</span>
                            <h2 class="font-mono text-2xl font-bold text-[#D9381E]">{{ $order->booking_code }}</h2>
                            <p class="text-sm text-[#4A4D52] mt-1">{{ $order->vehicle->full_name }} &bull; <span class="font-mono font-bold text-[#141517]">{{ $order->vehicle->plate_number }}</span></p>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="inline-flex px-3 py-1 font-mono text-xs font-bold uppercase tracking-wider bg-[#141517] text-white">
                                {{ $order->status_label }}
                            </span>
                            <p class="font-mono text-xs text-[#5C6066] mt-2">Jadwal: {{ $order->scheduled_date->translatedFormat('d M Y') }} {{ $order->scheduled_time }}</p>
                        </div>
                    </div>

                    <!-- Progress Stepper -->
                    @if ($order->status !== 'dibatalkan')
                        <div class="grid grid-cols-5 gap-2 pt-1">
                            @foreach ($flow as $idx => $stepKey)
                                @php $done = $currentIdx !== false && $idx <= $currentIdx; @endphp
                                <div class="text-center">
                                    <div class="h-2 mb-2 {{ $done ? 'bg-[#D9381E]' : 'bg-[#E2DFD7]' }}"></div>
                                    <span class="font-mono text-[10px] sm:text-[11px] font-semibold uppercase {{ $done ? 'text-[#141517]' : 'text-[#8C8F94]' }} block leading-tight">
                                        {{ \App\Models\ServiceOrder::STATUSES[$stepKey] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Keluhan & Hasil Pemeriksaan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-[#F4F2ED] border border-[#141517]/15 p-4">
                            <span class="font-mono text-[11px] font-semibold text-[#5C6066] uppercase tracking-wider">Keluhan Awal</span>
                            <p class="text-sm text-[#141517] mt-1.5">{{ $order->complaint }}</p>
                        </div>
                        <div class="bg-[#F4F2ED] border border-[#141517]/15 p-4">
                            <span class="font-mono text-[11px] font-semibold text-[#D9381E] uppercase tracking-wider">Hasil Pemeriksaan Mekanik</span>
                            <p class="text-sm text-[#141517] mt-1.5">{{ $order->inspection_notes ?: 'Menunggu pemeriksaan fisik oleh mekanik.' }}</p>
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="border border-[#141517]/20 p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-display font-bold text-[#141517] text-base">Rincian Biaya Perbaikan</h3>
                            <span class="font-mono text-[11px] font-bold uppercase px-2.5 py-1 {{ $order->payment_status === 'lunas' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </div>

                        @if ($order->items->count() > 0)
                            <div class="divide-y divide-[#141517]/10 text-sm">
                                @foreach ($order->items as $item)
                                    <div class="py-2.5 flex items-center justify-between gap-4">
                                        <div>
                                            <span class="text-[#141517] font-medium">{{ $item->item_name }}</span>
                                            <span class="font-mono text-xs text-[#5C6066] ml-2">({{ ucfirst($item->type) }} &times; {{ $item->qty }})</span>
                                        </div>
                                        <span class="font-mono font-semibold text-[#141517]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 pt-4 border-t border-[#141517]/15 flex items-center justify-between text-sm">
                                <span class="text-[#5C6066]">Total Biaya</span>
                                <span class="font-mono text-lg font-bold text-[#D9381E]">Rp {{ number_format($order->total_cost, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-[#5C6066] mt-1 font-mono">
                                <span>Sudah Dibayar</span>
                                <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <p class="text-sm text-[#5C6066]">
                                @if ($order->estimated_cost > 0)
                                    Estimasi awal: <strong class="font-mono text-[#141517]">Rp {{ number_format($order->estimated_cost, 0, ',', '.') }}</strong>. Rincian item akan muncul setelah pemeriksaan selesai.
                                @else
                                    Rincian biaya akan ditentukan setelah kendaraan diperiksa oleh mekanik.
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white border border-[#141517]/20 p-10 text-center">
                    <p class="text-[#141517] font-semibold">Data servis tidak ditemukan untuk "{{ $query }}".</p>
                    <p class="text-xs text-[#5C6066] mt-1">Pastikan kode booking atau nomor plat kendaraan sudah benar.</p>
                </div>
            @endforelse
        @endif
    </div>
</section>
@endsection
