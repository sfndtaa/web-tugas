@extends('layouts.app')

@section('title', $product->name . ' - WeBites Kalimantan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-6 font-medium">
        <a href="{{ route('home') }}" class="hover:text-brand-800">Beranda</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-brand-800">Katalog</a>
        <span>/</span>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-brand-800">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-zinc-800 font-bold truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <!-- Product Main View -->
    <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-sm p-6 sm:p-10 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            
            <!-- Image Showcase -->
            <div class="lg:col-span-5 space-y-4">
                <div class="relative overflow-hidden rounded-3xl aspect-square bg-zinc-100 border border-zinc-200">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                    
                    @if($product->has_discount)
                        <div class="absolute top-4 left-4 bg-rose-500 text-white font-extrabold text-xs px-3 py-1.5 rounded-full shadow-md">
                            Diskon {{ $product->discount_percent }}%
                        </div>
                    @endif

                    <div class="absolute bottom-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-medium px-3 py-1.5 rounded-full flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-amber-400"></i>
                        <span>{{ $product->origin_region }}</span>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-3 pt-2">
                    <div class="bg-cream-50 p-3 rounded-2xl text-center border border-cream-200/60">
                        <i class="fa-solid fa-leaf text-brand-700 text-base mb-1"></i>
                        <p class="text-[10px] font-bold text-zinc-800">100% Asli</p>
                    </div>
                    <div class="bg-cream-50 p-3 rounded-2xl text-center border border-cream-200/60">
                        <i class="fa-solid fa-shield-halved text-brand-700 text-base mb-1"></i>
                        <p class="text-[10px] font-bold text-zinc-800">Halal & Higienis</p>
                    </div>
                    <div class="bg-cream-50 p-3 rounded-2xl text-center border border-cream-200/60">
                        <i class="fa-solid fa-box text-brand-700 text-base mb-1"></i>
                        <p class="text-[10px] font-bold text-zinc-800">Packing Rapi</p>
                    </div>
                </div>
            </div>

            <!-- Product Details & Purchase Controls -->
            <div class="lg:col-span-7 space-y-6">
                
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-brand-50 text-brand-800 text-xs font-bold px-3 py-1 rounded-full">
                            {{ $product->category->name }}
                        </span>
                        <span class="text-xs text-zinc-400 font-medium">
                            <i class="fa-solid fa-fire text-amber-500 mr-1"></i> Terjual {{ $product->sold_count }} kali
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 leading-snug">
                        {{ $product->name }}
                    </h1>
                </div>

                <!-- Price Box -->
                <div class="p-4 sm:p-5 rounded-2xl bg-cream-50 border border-cream-200 flex items-baseline gap-3">
                    <span class="text-2xl sm:text-3xl font-black text-brand-950">
                        Rp {{ number_format($product->final_price, 0, ',', '.') }}
                    </span>
                    @if($product->has_discount)
                        <span class="text-sm text-zinc-400 line-through font-medium">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <span class="text-xs font-bold text-rose-600 bg-rose-100 px-2 py-0.5 rounded-lg">
                            Hemat Rp {{ number_format($product->price - $product->discount_price, 0, ',', '.') }}
                        </span>
                    @endif
                </div>

                <!-- Stock Status -->
                <div class="flex items-center gap-2 text-xs">
                    <span class="font-bold text-zinc-700">Ketersediaan:</span>
                    @if($product->is_in_stock)
                        <span class="inline-flex items-center gap-1.5 text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full font-bold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Stok Tersedia ({{ $product->stock }} unit)
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-full font-bold">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            Stok Habis
                        </span>
                    @endif
                </div>

                <!-- Purchase Form -->
                @if($product->is_in_stock)
                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-4 pt-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex items-center gap-4">
                            <label class="text-xs font-bold text-zinc-700">Jumlah Beli:</label>
                            <div class="flex items-center border border-zinc-200 rounded-2xl bg-zinc-50 overflow-hidden w-36">
                                <button type="button" onclick="decrementQty()" class="w-10 h-10 flex items-center justify-center text-zinc-600 hover:bg-zinc-200 font-bold transition-colors">
                                    -
                                </button>
                                <input type="number" id="qtyInput" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                                       class="w-16 h-10 text-center bg-transparent text-xs font-bold focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" onclick="incrementQty({{ $product->stock }})" class="w-10 h-10 flex items-center justify-center text-zinc-600 hover:bg-zinc-200 font-bold transition-colors">
                                    +
                                </button>
                            </div>
                            <span class="text-xs text-zinc-400">Maks. {{ $product->stock }}</span>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <button type="submit" class="flex-1 py-3.5 px-6 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs sm:text-sm rounded-2xl shadow-lg shadow-brand-800/20 transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                                <i class="fa-solid fa-basket-shopping text-base"></i>
                                <span>Tambahkan ke Keranjang</span>
                            </button>
                            <a href="{{ route('cart.index') }}" class="py-3.5 px-5 border border-zinc-200 hover:bg-zinc-50 text-zinc-700 font-bold text-xs sm:text-sm rounded-2xl transition-colors flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Lihat Keranjang</span>
                            </a>
                        </div>
                    </form>
                @else
                    <div class="p-4 bg-zinc-100 rounded-2xl text-center text-xs text-zinc-500 font-medium">
                        Produk ini sedang habis persediaannya di gudang WeBites. Silakan periksa kembali nanti atau pilih varian lainnya.
                    </div>
                @endif

                <!-- Product Details Accordion / Tabs -->
                <div class="pt-6 border-t border-zinc-100 space-y-4">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-2">Deskripsi Produk</h3>
                        <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed whitespace-pre-line">
                            {{ $product->description }}
                        </p>
                    </div>

                    @if($product->composition)
                        <div class="bg-zinc-50 p-4 rounded-2xl border border-zinc-200/80">
                            <h4 class="text-xs font-bold text-zinc-800 mb-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-mortar-pestle text-amberborneo-600"></i> Komposisi & Bahan Baku:
                            </h4>
                            <p class="text-xs text-zinc-600 leading-relaxed">
                                {{ $product->composition }}
                            </p>
                        </div>
                    @endif

                    <div class="flex items-center gap-2 text-xs text-zinc-500">
                        <i class="fa-solid fa-map-pin text-brand-700"></i>
                        <span>Asal Pengiriman: <strong>{{ $product->origin_region }}</strong></span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mb-12">
            <h2 class="text-xl font-extrabold text-zinc-900 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-layer-group text-brand-700"></i>
                <span>Produk Terkait Lainnya</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200/80 shadow-sm hover:shadow-md transition-shadow flex flex-col">
                        <div class="aspect-[4/3] relative bg-zinc-100 overflow-hidden">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-amberborneo-600 uppercase">{{ $rel->category->name }}</span>
                                <h3 class="text-xs font-bold text-zinc-800 truncate mt-1">
                                    <a href="{{ route('products.show', $rel->slug) }}" class="hover:text-brand-800">{{ $rel->name }}</a>
                                </h3>
                            </div>
                            <div class="flex items-center justify-between mt-3 pt-2 border-t border-zinc-100">
                                <span class="text-xs font-black text-brand-950">Rp {{ number_format($rel->final_price, 0, ',', '.') }}</span>
                                <a href="{{ route('products.show', $rel->slug) }}" class="text-xs text-brand-800 font-bold hover:underline">Lihat &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

@push('scripts')
<script>
    function incrementQty(max) {
        const input = document.getElementById('qtyInput');
        let current = parseInt(input.value) || 1;
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decrementQty() {
        const input = document.getElementById('qtyInput');
        let current = parseInt(input.value) || 1;
        if (current > 1) {
            input.value = current - 1;
        }
    }
</script>
@endpush
@endsection
