@extends('layouts.dashboard')

@section('page_title', 'Data Pelanggan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Customer List -->
    <div class="lg:col-span-2 space-y-4">
        <form action="{{ route('dashboard.customers.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no. HP, atau email..." class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold cursor-pointer">Cari</button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Pelanggan</th>
                            <th class="px-6 py-3.5">Kontak</th>
                            <th class="px-6 py-3.5 text-center">Kendaraan</th>
                            <th class="px-6 py-3.5 text-center">Total Servis</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($customers as $cust)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-900 block">{{ $cust->name }}</span>
                                    <span class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($cust->address, 40) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-slate-800 block">{{ $cust->phone }}</span>
                                    <span class="text-xs text-slate-500">{{ $cust->email ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $cust->vehicles_count }}</td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $cust->service_orders_count }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('dashboard.customers.show', $cust) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($customers->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">{{ $customers->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Add Customer Form -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit">
        <h3 class="font-display font-bold text-base text-slate-900 mb-4">Tambah Pelanggan Baru</h3>
        <form action="{{ route('dashboard.customers.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp *</label>
                <input type="text" name="phone" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm cursor-pointer">
                Simpan Pelanggan
            </button>
        </form>
    </div>
</div>
@endsection
