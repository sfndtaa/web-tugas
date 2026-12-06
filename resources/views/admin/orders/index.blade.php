@extends('admin.layouts.app')

@section('page_title', 'Manajemen Pesanan')

@section('content')
<div class="space-y-6">
    
    <!-- Status Filter Badges Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'))) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap {{ !request('status') ? 'bg-brand-800 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), ['status' => 'pending'])) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('status') === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Menunggu</span>
            <span class="text-[10px] {{ request('status') === 'pending' ? 'bg-amber-700' : 'bg-amber-100 text-amber-800' }} px-1.5 py-0.2 rounded-full font-black">
                {{ $counts['pending'] }}
            </span>
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), ['status' => 'confirmed'])) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('status') === 'confirmed' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Dikonfirmasi</span>
            <span class="text-[10px] {{ request('status') === 'confirmed' ? 'bg-blue-700' : 'bg-blue-100 text-blue-800' }} px-1.5 py-0.2 rounded-full font-black">
                {{ $counts['confirmed'] }}
            </span>
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), ['status' => 'processing'])) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('status') === 'processing' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Diproses</span>
            <span class="text-[10px] {{ request('status') === 'processing' ? 'bg-indigo-700' : 'bg-indigo-100 text-indigo-800' }} px-1.5 py-0.2 rounded-full font-black">
                {{ $counts['processing'] }}
            </span>
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), ['status' => 'shipped'])) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('status') === 'shipped' ? 'bg-purple-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Siap / Dikirim</span>
            <span class="text-[10px] {{ request('status') === 'shipped' ? 'bg-purple-700' : 'bg-purple-100 text-purple-800' }} px-1.5 py-0.2 rounded-full font-black">
                {{ $counts['shipped'] }}
            </span>
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), ['status' => 'completed'])) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('status') === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Selesai</span>
            <span class="text-[10px] {{ request('status') === 'completed' ? 'bg-emerald-700' : 'bg-emerald-100 text-emerald-800' }} px-1.5 py-0.2 rounded-full font-black">
                {{ $counts['completed'] }}
            </span>
        </a>
        <a href="{{ route('admin.orders.index', array_merge(request()->except('status', 'page'), ['status' => 'cancelled'])) }}" 
           class="px-4 py-2 rounded-2xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('status') === 'cancelled' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            <span>Dibatalkan</span>
            <span class="text-[10px] {{ request('status') === 'cancelled' ? 'bg-rose-700' : 'bg-rose-100 text-rose-800' }} px-1.5 py-0.2 rounded-full font-black">
                {{ $counts['cancelled'] }}
            </span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <!-- Search -->
            <div class="sm:col-span-4 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pesanan / pelanggan..." 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
            </div>

            <!-- Payment Filter -->
            <div class="sm:col-span-3">
                <select name="payment_status" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                    <option value="">Semua Status Bayar</option>
                    <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>

            <!-- Start Date -->
            <div class="sm:col-span-2">
                <input type="date" name="start_date" value="{{ request('start_date') }}" title="Mulai Tanggal" 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-2.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
            </div>

            <!-- End Date -->
            <div class="sm:col-span-2">
                <input type="date" name="end_date" value="{{ request('end_date') }}" title="Sampai Tanggal" 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-2.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
            </div>

            <div class="sm:col-span-1">
                <button type="submit" class="w-full py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Kode Pesanan</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Tanggal Masuk</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4">Total Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Status Bayar</th>
                        <th class="py-3.5 px-4 text-center">Status Pesanan</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-brand-800 hover:underline">
                                    {{ $ord->order_code }}
                                </a>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $ord->customer_name }}</span>
                                <span class="text-[10px] text-slate-400 block">{{ $ord->customer_phone }}</span>
                            </td>

                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $ord->created_at->translatedFormat('d M Y, H:i') }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-700 block uppercase">{{ $ord->payment_method === 'cod' ? 'COD' : 'Transfer ' . ($ord->bank_name ?? 'Bank') }}</span>
                                <span class="text-[10px] text-slate-400">{{ $ord->shipping_method }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-black text-slate-900">
                                Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $ord->payment_status_badge_class }}">
                                    {{ $ord->payment_status_label }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $ord->status_badge_class }}">
                                    {{ $ord->status_label }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.orders.show', $ord->id) }}" class="px-3 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 font-bold rounded-lg transition-colors text-[11px]" title="Kelola Pesanan">
                                        Proses
                                    </a>
                                    <a href="{{ route('admin.orders.invoice', $ord->id) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors" title="Cetak Invoice">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-slate-400">Tidak ada pesanan yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex justify-center">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection
