@extends('layouts.dashboard')

@section('page_title', 'Pengaturan Profil Bengkel')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('dashboard.settings.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-5">
        @csrf
        @method('PUT')

        <div class="border-b border-slate-200 pb-4">
            <h2 class="font-display text-lg font-bold text-slate-900">Informasi Bengkel</h2>
            <p class="text-xs text-slate-500 mt-1">Data ini ditampilkan di Website Pelanggan dan Nota / Invoice Servis.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Bengkel *</label>
                <input type="text" name="name" value="{{ old('name', $setting->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat Bengkel</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('description', $setting->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap *</label>
            <input type="text" name="address" value="{{ old('address', $setting->address) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon *</label>
                <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">WhatsApp (628...) *</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Operasional *</label>
            <input type="text" name="operating_hours" value="{{ old('operating_hours', $setting->operating_hours) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
