@extends('admin.layouts.app')

@section('page_title', 'Riwayat Mutasi Stok')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Audit Log Pergerakan Stok</h1>
            <p class="text-xs text-slate-500">Seluruh pencatatan stok masuk, stok keluar, penjualan pesanan, dan pengembalian barang.</p>
        </div>
        <a href="{{ route('admin.inventory.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">
            &larr; Kembali ke Inventori
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.inventory.history') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <select name="product_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <option value="">Semua Produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>

            <select name="type" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <option value="">Semua Jenis Mutasi</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stok Masuk / Restock</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stok Keluar Manual</option>
                <option value="sale" {{ request('type') === 'sale' ? 'selected' : '' }}>Penjualan Pesanan</option>
                <option value="cancellation" {{ request('type') === 'cancellation' ? 'selected' : '' }}>Pengembalian Batal</option>
                <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Penyesuaian Opname</option>
            </select>

            @if(request()->anyFilled(['product_id', 'type']))
                <a href="{{ route('admin.inventory.history') }}" class="text-xs font-bold text-rose-600 hover:underline">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4">Tipe Mutasi</th>
                        <th class="py-3.5 px-4 text-center">Perubahan</th>
                        <th class="py-3.5 px-4 text-center">Stok Awal &rarr; Akhir</th>
                        <th class="py-3.5 px-4">Referensi / No. Order</th>
                        <th class="py-3.5 px-4">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($histories as $h)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                {{ $h->created_at->translatedFormat('d M Y, H:i') }}
                            </td>

                            <td class="py-3 px-4 font-bold text-slate-800">
                                {{ $h->product->name }}
                            </td>

                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $h->type_badge_class }}">
                                    {{ $h->type_label }}
                                </span>
                            </td>

                            <td class="py-3 px-4 text-center font-black">
                                @if(in_array($h->type, ['in', 'cancellation']))
                                    <span class="text-emerald-600">+{{ $h->quantity }}</span>
                                @elseif(in_array($h->type, ['out', 'sale']))
                                    <span class="text-rose-600">-{{ $h->quantity }}</span>
                                @else
                                    <span class="text-blue-600">&plusmn;{{ $h->quantity }}</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center font-mono text-slate-700">
                                {{ $h->previous_stock }} &rarr; <strong>{{ $h->current_stock }}</strong>
                            </td>

                            <td class="py-3 px-4 font-mono font-semibold text-slate-700">
                                {{ $h->reference ?? '-' }}
                            </td>

                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate" title="{{ $h->notes }}">
                                {{ $h->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">Belum ada riwayat mutasi stok yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex justify-center">
            {{ $histories->links() }}
        </div>
    </div>

</div>
@endsection
