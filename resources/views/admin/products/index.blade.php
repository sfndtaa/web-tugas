@extends('admin.layouts.app')

@section('page_title', 'Manajemen Produk')

@section('content')
<div class="space-y-6">
    
    <!-- Top Action & Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-60">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
            </div>

            <select name="category" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="stock_status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <option value="">Semua Stok</option>
                <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Hampir Habis (<= Min)</option>
                <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>

            @if(request()->anyFilled(['search', 'category', 'stock_status']))
                <a href="{{ route('admin.products.index') }}" class="px-3 py-2 text-xs font-bold text-rose-600 hover:underline">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.products.create') }}" class="w-full sm:w-auto px-5 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Baru</span>
        </a>

    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4">Kategori & Asal</th>
                        <th class="py-3.5 px-4">Harga Normal</th>
                        <th class="py-3.5 px-4">Harga Promo</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-4 text-center">Terjual</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="font-bold text-slate-800 hover:text-brand-800 block truncate max-w-xs" title="Lihat di katalog">
                                            {{ $prod->name }} <i class="fa-solid fa-arrow-up-right-from-square text-[9px] text-slate-400"></i>
                                        </a>
                                        @if($prod->is_featured)
                                            <span class="inline-block mt-0.5 bg-amber-100 text-amber-800 text-[9px] font-extrabold px-1.5 py-0.2 rounded">Unggulan</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block">{{ $prod->category->name }}</span>
                                <span class="text-[10px] text-slate-400 block">{{ $prod->origin_region }}</span>
                            </td>

                            <td class="py-3 px-4 font-semibold text-slate-700">
                                Rp {{ number_format($prod->price, 0, ',', '.') }}
                            </td>

                            <td class="py-3 px-4">
                                @if($prod->discount_price)
                                    <span class="font-bold text-rose-600 block">Rp {{ number_format($prod->discount_price, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-rose-500 font-bold">Hemat {{ $prod->discount_percent }}%</span>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-lg text-[11px] font-black {{ $prod->stock <= 0 ? 'bg-rose-100 text-rose-800' : ($prod->is_low_stock ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $prod->stock }} unit
                                </span>
                            </td>

                            <td class="py-3 px-4 text-center font-bold text-slate-700">
                                {{ $prod->sold_count }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('admin.products.toggle', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold transition-all {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}" title="Klik untuk mengubah status aktif/nonaktif">
                                        {{ $prod->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-1.5 text-slate-500 hover:text-brand-800 hover:bg-slate-100 rounded-lg transition-colors" title="Edit Produk">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $prod->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Produk">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-slate-400">Tidak ada produk yang cocok dengan pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex justify-center">
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
