@extends('layouts.app')

@section('title', 'Katalog Oleh-Oleh Khas Kalimantan - WeBites')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-brand-950 via-brand-900 to-brand-950 text-white py-12 border-b border-brand-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-emerald-300/80 mb-2 font-medium">
                    <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                    <span>/</span>
                    <span class="text-white">Katalog Produk</span>
                    @if($selectedCategory)
                        <span>/</span>
                        <span class="text-amber-300">{{ $selectedCategory->name }}</span>
                    @endif
                </nav>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Katalog Oleh-Oleh Borneo</h1>
                <p class="text-xs sm:text-sm text-emerald-100/70 mt-1">Pilihan lengkap kuliner khas Kalimantan asli, segar, dan berkualitas terjamin.</p>
            </div>

            <div class="text-xs bg-brand-800/80 border border-brand-700/80 px-4 py-2.5 rounded-2xl flex items-center gap-2 text-emerald-200">
                <i class="fa-solid fa-boxes-stacked text-amber-400"></i>
                <span>Menampilkan <strong>{{ $products->total() }}</strong> varian produk</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Filter and Search Bar -->
    <div class="bg-white p-5 rounded-3xl border border-zinc-200/80 shadow-sm mb-8 space-y-4">
        
        <!-- Search and Sort Row -->
        <form action="{{ route('products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            <!-- Search Field -->
            <div class="sm:col-span-8 relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama produk, amplang, mandai, daerah asal..." 
                       class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-2xl pl-10 pr-10 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                @if(request('search'))
                    <a href="{{ route('products.index', array_merge(request()->except('search'), ['category' => request('category')])) }}" 
                       class="absolute right-3.5 top-3 text-zinc-400 hover:text-zinc-600" title="Hapus pencarian">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>

            <!-- Sort Dropdown -->
            <div class="sm:col-span-3">
                <select name="sort" onchange="this.form.submit()" 
                        class="w-full bg-zinc-50 border border-zinc-200 text-zinc-700 text-xs rounded-2xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Paling Laris</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Termurah</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Termahal</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A - Z</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div class="sm:col-span-1">
                <button type="submit" class="w-full py-3 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-2xl shadow-sm transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>

        <!-- Category Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-1 no-scrollbar">
            <a href="{{ route('products.index', array_merge(request()->except('category', 'page'))) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ !request('category') ? 'bg-brand-800 text-white shadow-sm' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200' }}">
                Semua Kategori
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('products.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ request('category') == $cat->slug ? 'bg-brand-800 text-white shadow-sm' : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200' }}">
                    <span>{{ $cat->name }}</span>
                    <span class="text-[10px] opacity-75 font-normal">({{ $cat->products_count }})</span>
                </a>
            @endforeach
        </div>

    </div>

    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="group bg-white rounded-3xl overflow-hidden border border-zinc-200/80 shadow-sm hover:shadow-xl hover:border-brand-500/50 transition-all duration-300 flex flex-col">
                    
                    <!-- Product Image -->
                    <div class="relative overflow-hidden aspect-[4/3] bg-zinc-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Badges -->
                        <div class="absolute top-3 left-3 flex flex-col gap-1.5 items-start">
                            @if($product->has_discount)
                                <span class="bg-rose-500 text-white font-extrabold text-[10px] px-2.5 py-1 rounded-full shadow-sm">
                                    Hemat {{ $product->discount_percent }}%
                                </span>
                            @endif
                            <span class="bg-brand-950/80 text-amber-300 text-[10px] font-bold px-2.5 py-0.5 rounded-full backdrop-blur-sm">
                                {{ $product->category->name }}
                            </span>
                        </div>

                        <!-- Origin Badge -->
                        <div class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-md text-white text-[10px] font-medium px-2.5 py-1 rounded-full flex items-center gap-1">
                            <i class="fa-solid fa-location-dot text-amber-400"></i>
                            <span class="truncate max-w-[140px]">{{ $product->origin_region }}</span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-zinc-900 group-hover:text-brand-800 transition-colors line-clamp-2 leading-snug">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="text-xs text-zinc-500 line-clamp-2 mt-1.5 leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-zinc-100">
                            <!-- Price & Stock -->
                            <div class="flex items-baseline justify-between mb-3">
                                <div>
                                    <span class="text-base font-extrabold text-brand-950">
                                        Rp {{ number_format($product->final_price, 0, ',', '.') }}
                                    </span>
                                    @if($product->has_discount)
                                        <span class="text-xs text-zinc-400 line-through ml-1.5 font-medium">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[11px] {{ $product->is_in_stock ? 'text-emerald-700 bg-emerald-50' : 'text-rose-700 bg-rose-50' }} px-2 py-0.5 rounded-full font-semibold">
                                    {{ $product->is_in_stock ? 'Stok ' . $product->stock : 'Habis' }}
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="flex-1 text-center py-2.5 px-3 border border-zinc-200 text-xs font-bold text-zinc-700 hover:bg-zinc-50 rounded-xl transition-colors">
                                    Detail
                                </a>

                                @if($product->is_in_stock)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="p-2.5 bg-brand-800 hover:bg-brand-900 text-white rounded-xl transition-all hover:scale-105 shadow-sm" title="Tambah ke Keranjang">
                                            <i class="fa-solid fa-cart-plus text-sm"></i>
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="p-2.5 bg-zinc-200 text-zinc-400 rounded-xl cursor-not-allowed">
                                        <i class="fa-solid fa-ban text-sm"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 border border-zinc-200 text-center max-w-md mx-auto my-8">
            <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amberborneo-600 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="text-base font-bold text-zinc-800">Produk Tidak Ditemukan</h3>
            <p class="text-xs text-zinc-500 mt-1.5 leading-relaxed">
                Maaf, tidak ada produk yang cocok dengan kriteria pencarian atau filter yang Anda pilih.
            </p>
            <div class="pt-5">
                <a href="{{ route('products.index') }}" class="inline-block px-5 py-2.5 bg-brand-800 text-white text-xs font-bold rounded-xl hover:bg-brand-900 transition-colors">
                    Reset Semua Filter
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
