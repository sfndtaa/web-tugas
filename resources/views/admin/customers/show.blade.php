@extends('admin.layouts.app')

@section('page_title', 'Profil Pelanggan: ' . $customer->name)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.customers.index') }}" class="text-xs text-brand-800 font-bold hover:underline">
            &larr; Kembali ke Daftar Pelanggan
        </a>
    </div>

    <!-- Customer Overview Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-6 border-b border-slate-100">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-brand-800 text-white font-black text-2xl flex items-center justify-center shadow-md">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900">{{ $customer->name }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5"><i class="fa-solid fa-phone text-slate-400 mr-1"></i> {{ $customer->phone }}</p>
                    @if($customer->email)
                        <p class="text-xs text-slate-500"><i class="fa-solid fa-envelope text-slate-400 mr-1"></i> {{ $customer->email }}</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-center">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Total Pesanan</span>
                    <span class="text-xl font-black text-slate-800">{{ $customer->total_orders }}x</span>
                </div>
                <div class="bg-brand-50 border border-brand-200 rounded-2xl p-4 text-center">
                    <span class="text-[10px] font-bold uppercase text-brand-700 block">Total Belanja</span>
                    <span class="text-xl font-black text-brand-950">Rp {{ number_format($customer->total_spent, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="pt-4 text-xs">
            <span class="font-bold text-slate-500 block">Alamat Pengiriman Utama:</span>
            <p class="text-slate-700 mt-1 bg-slate-50 p-3 rounded-xl border border-slate-200 max-w-xl">
                {{ $customer->address ?? 'Belum ada alamat pengiriman tersimpan.' }}
            </p>
        </div>
    </div>

    <!-- Order History of Customer -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-4">
        <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-receipt text-brand-800"></i>
            <span>Riwayat Transaksi Pelanggan ({{ $customer->orders->count() }})</span>
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Kode Pesanan</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Metode Bayar</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4 text-center">Status Bayar</th>
                        <th class="py-3 px-4 text-center">Status Pesanan</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->orders as $ord)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">
                                {{ $ord->order_code }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $ord->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-700 uppercase">
                                {{ $ord->payment_method === 'cod' ? 'COD' : 'Transfer ' . ($ord->bank_name ?? '') }}
                            </td>
                            <td class="py-3 px-4 font-black text-slate-900">
                                Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->payment_status_badge_class }}">
                                    {{ $ord->payment_status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_badge_class }}">
                                    {{ $ord->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 font-bold rounded-lg text-[11px] transition-colors">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-slate-400">Belum ada riwayat pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
