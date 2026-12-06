@extends('admin.layouts.app')

@section('page_title', 'Data Pelanggan')

@section('content')
<div class="space-y-6">
    
    <!-- Top Filter -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="w-full sm:w-auto relative flex-1 sm:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no HP, atau email pelanggan..." 
                   class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
        </form>

        <span class="text-xs text-slate-500">
            Total terdaftar: <strong>{{ $customers->total() }}</strong> pelanggan
        </span>
    </div>

    <!-- Customer Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Nama Pelanggan</th>
                        <th class="py-3.5 px-4">Kontak WhatsApp / Telp</th>
                        <th class="py-3.5 px-4">Alamat Pengiriman</th>
                        <th class="py-3.5 px-4 text-center">Total Pesanan</th>
                        <th class="py-3.5 px-4 text-right">Total Akumulasi Belanja</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $c)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-brand-50 text-brand-800 font-black flex items-center justify-center text-xs">
                                        {{ substr($c->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-slate-900 block">{{ $c->name }}</span>
                                        <span class="text-[11px] text-slate-400">{{ $c->email ?? 'Tanpa email' }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 font-mono font-medium text-slate-700">
                                {{ $c->phone }}
                            </td>

                            <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate" title="{{ $c->address }}">
                                {{ $c->address ?? '-' }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <span class="bg-slate-100 font-bold text-slate-800 px-2.5 py-1 rounded-lg text-xs">
                                    {{ $c->total_orders }}x
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right font-black text-brand-950">
                                Rp {{ number_format($c->total_spent, 0, ',', '.') }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('admin.customers.show', $c->id) }}" class="px-3 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 font-bold rounded-lg transition-colors text-[11px]">
                                    Lihat Riwayat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Belum ada data pelanggan yang tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex justify-center">
            {{ $customers->links() }}
        </div>
    </div>

</div>
@endsection
