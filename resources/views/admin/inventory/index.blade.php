@extends('admin.layouts.app')

@section('page_title', 'Manajemen Stok & Inventori')

@section('content')
<div class="space-y-6">
    
    <!-- Inventory KPI Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Unit di Gudang</span>
                <h3 class="text-2xl font-black text-slate-900">{{ number_format($totalStock, 0, ',', '.') }} unit</h3>
                <span class="text-[10px] text-emerald-600 font-semibold block mt-1">Seluruh varian produk WeBites</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-800 flex items-center justify-center text-xl">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Stok Hampir Habis</span>
                <h3 class="text-2xl font-black text-amber-600">{{ $lowStockCount }} produk</h3>
                <a href="{{ route('admin.inventory.index', ['stock_status' => 'low']) }}" class="text-[10px] text-amber-700 font-bold hover:underline block mt-1">
                    Filter produk hampir habis &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Stok Kosong / Habis</span>
                <h3 class="text-2xl font-black text-rose-600">{{ $outOfStockCount }} produk</h3>
                <a href="{{ route('admin.inventory.index', ['stock_status' => 'out']) }}" class="text-[10px] text-rose-700 font-bold hover:underline block mt-1">
                    Filter produk habis &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-ban"></i>
            </div>
        </div>
    </div>

    <!-- Actions & Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-60">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
            </div>

            <select name="stock_status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                <option value="">Semua Kondisi Stok</option>
                <option value="safe" {{ request('stock_status') === 'safe' ? 'selected' : '' }}>Stok Aman (> Min)</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Hampir Habis (<= Min)</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Stok Kosong (0)</option>
            </select>

            @if(request()->anyFilled(['search', 'stock_status']))
                <a href="{{ route('admin.inventory.index') }}" class="px-3 py-2 text-xs font-bold text-rose-600 hover:underline">
                    Reset
                </a>
            @endif
        </form>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.inventory.history') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Riwayat Mutasi Stok</span>
            </a>

            <button type="button" onclick="openRestockModal()" 
                    class="px-5 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-plus-minus"></i>
                <span>Penyesuaian / Restock</span>
            </button>
        </div>

    </div>

    <!-- Stock Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Produk</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-center">Stok Saat Ini</th>
                        <th class="py-3.5 px-4 text-center">Batas Minimum</th>
                        <th class="py-3.5 px-4 text-center">Status Kondisi</th>
                        <th class="py-3.5 px-4 text-center">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                    <div>
                                        <span class="font-bold text-slate-800 block truncate max-w-xs">{{ $prod->name }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $prod->origin_region }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3 px-4 text-slate-600 font-medium">
                                {{ $prod->category->name }}
                            </td>

                            <td class="py-3 px-4 text-center font-black text-sm text-slate-900">
                                {{ $prod->stock }} unit
                            </td>

                            <td class="py-3 px-4 text-center text-slate-500">
                                {{ $prod->min_stock }} unit
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if($prod->stock <= 0)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-200">
                                        Habis
                                    </span>
                                @elseif($prod->stock <= $prod->min_stock)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                        Menipis
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center">
                                <button type="button" onclick="openRestockModal('{{ $prod->id }}', '{{ addslashes($prod->name) }}', '{{ $prod->stock }}')" 
                                        class="px-3 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 font-bold rounded-lg transition-colors text-[11px]">
                                    Sesuaikan
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Tidak ada produk dalam daftar inventori.</td>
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

<!-- Modal Penyesuaian / Restock Stok -->
<div id="restockModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full p-6 space-y-4 animate-scale-in">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-brand-800"></i>
                <span>Penyesuaian Stok Produk</span>
            </h3>
            <button type="button" onclick="closeRestockModal()" class="text-slate-400 hover:text-slate-600 p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.inventory.adjust') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Produk</label>
                <select name="product_id" id="modalProductId" required class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-700">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (Sisa: {{ $p->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Mutasi Stok</label>
                <select name="type" required class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-700">
                    <option value="in">Stok Masuk / Restock Tambahan (+)</option>
                    <option value="out">Stok Keluar Manual / Rusak (-)</option>
                    <option value="adjustment">Penyesuaian Total Fisik (Opname Gudang)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Unit <span class="text-rose-500">*</span></label>
                <input type="number" name="quantity" min="1" required placeholder="Contoh: 20" 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan / Catatan</label>
                <input type="text" name="notes" placeholder="Contoh: Pasokan baru dari perajin Samarinda" 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeRestockModal()" class="px-4 py-2 border border-slate-200 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openRestockModal(productId = null) {
        const modal = document.getElementById('restockModal');
        if (productId) {
            document.getElementById('modalProductId').value = productId;
        }
        modal.classList.remove('hidden');
    }

    function closeRestockModal() {
        document.getElementById('restockModal').classList.add('hidden');
    }
</script>
@endpush
@endsection
