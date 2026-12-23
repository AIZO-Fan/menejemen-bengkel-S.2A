@props(['type' => 'status', 'value'])

@php
    $classes = match($type) {
        'status' => match($value) {
            'menunggu' => 'bg-slate-100 text-slate-700 border-slate-200',
            'diperiksa' => 'bg-sky-50 text-sky-700 border-sky-200',
            'dikerjakan' => 'bg-amber-50 text-amber-700 border-amber-200',
            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'diambil' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        },
        'payment' => match($value) {
            'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dp' => 'bg-amber-50 text-amber-700 border-amber-200',
            default => 'bg-rose-50 text-rose-700 border-rose-200',
        },
        'source' => match($value) {
            'online' => 'bg-violet-50 text-violet-700 border-violet-200',
            'whatsapp' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'telepon' => 'bg-sky-50 text-sky-700 border-sky-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        },
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $label = match($type) {
        'status' => \App\Models\ServiceOrder::STATUSES[$value] ?? $value,
        'payment' => \App\Models\ServiceOrder::PAYMENT_STATUSES[$value] ?? $value,
        'source' => \App\Models\ServiceOrder::SOURCES[$value] ?? $value,
        default => $value,
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $classes }}">
    {{ $label }}
</span>
