@extends('layouts.app')

@section('title', 'WeBites - Oleh-Oleh Khas Kalimantan Asli & Terpercaya')

@section('content')
<!-- Hero Section -->
<section class="bg-brand-950 text-white py-12 md:py-16 border-b border-brand-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-900 border border-brand-800 text-amber-300 text-xs font-semibold">
                    <i class="fa-solid fa-store text-amber-400"></i>
                    <span>Toko Oleh-Oleh Khas Kalimantan</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Taste the Best of <span class="text-amber-400">Borneo</span>
                </h1>

                <p class="text-sm sm:text-base text-zinc-300 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Menyediakan ragam oleh-oleh kuliner pilihan dari Samarinda, Balikpapan, Banjarmasin, dan Pontianak. Dibuat langsung oleh perajin dan UMKM lokal dengan cita rasa asli yang gurih, segar, dan terjaga kualitasnya.
                </p>

                <!-- Action CTA -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-2">
                    <a href="{{ route('products.index') }}" class="w-full sm:w-auto px-6 py-3 bg-amberborneo-600 hover:bg-amberborneo-700 text-white font-bold text-xs sm:text-sm rounded-xl shadow-md transition-colors flex items-center justify-center gap-2">
                        <span>Lihat Semua Produk</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('promotions.index') }}" class="w-full sm:w-auto px-5 py-3 bg-brand-900 hover:bg-brand-850 border border-brand-800 text-white font-semibold text-xs sm:text-sm rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-ticket text-amber-400"></i>
                        <span>Voucher & Promo</span>
                    </a>
                </div>

                <!-- Simple Info Badges -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-brand-900 text-left">
                    <div>
                        <p class="text-lg font-bold text-amber-400">100% Asli</p>
                        <p class="text-xs text-zinc-400">UMKM Kalimantan</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-amber-400">Pengemasan Rapi</p>
                        <p class="text-xs text-zinc-400">Aman ke Seluruh Indonesia</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-amber-400">Langsung Kirim</p>
                        <p class="text-xs text-zinc-400">Produksi Baru & Segar</p>
                    </div>
                </div>
            </div>

            <!-- Hero Image Showcase -->
            <div class="lg:col-span-5">
                <div class="bg-brand-900/60 border border-brand-800 rounded-2xl p-3 shadow-lg">
                    <img src="{{ asset('images/products/amplang.jpg') }}" 
                         alt="Amplang Ikan Khas Kalimantan" 
                         class="rounded-xl object-cover w-full h-72 sm:h-80 shadow">
                    <div class="mt-3 px-2 flex items-center justify-between text-xs text-zinc-300">
                        <div>
                            <span class="font-bold text-white block">Amplang Ikan Pipih Belida</span>
                            <span class="text-[11px] text-zinc-400">Khas Samarinda & Kotabaru</span>
                        </div>
                        <a href="{{ route('products.index') }}" class="text-amber-400 font-bold hover:underline">
                            Pesan Sekarang &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Category Section -->
<section class="py-12 bg-white border-b border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-zinc-900">Kategori Oleh-Oleh</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Pilih jenis camilan khas yang ingin Anda nikmati.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand-800 hover:text-amberborneo-600">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                   class="bg-zinc-50 hover:bg-brand-50/50 rounded-xl p-4 border border-zinc-200 hover:border-brand-600 transition-all text-center flex flex-col items-center">
                    <div class="w-12 h-12 rounded-xl bg-white border border-zinc-200 text-brand-800 flex items-center justify-center text-xl mb-3 shadow-sm">
                        @if($category->slug === 'kerupuk-dan-amplang')
                            <i class="fa-solid fa-fish"></i>
                        @elseif($category->slug === 'camilan-tradisional')
                            <i class="fa-solid fa-cookie"></i>
                        @elseif($category->slug === 'kue-khas-borneo')
                            <i class="fa-solid fa-cake-candles"></i>
                        @elseif($category->slug === 'olahan-lauk-dan-sambal')
                            <i class="fa-solid fa-fire-burner"></i>
                        @else
                            <i class="fa-solid fa-mug-hot"></i>
                        @endif
                    </div>
                    <h3 class="text-xs sm:text-sm font-bold text-zinc-800 line-clamp-1">
                        {{ $category->name }}
                    </h3>
                    <span class="text-[11px] text-zinc-400 mt-0.5">
                        {{ $category->products_count }} Produk
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-zinc-900">Produk Pilihan Kami</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Varian terpopuler yang paling sering dibawa pulang wisatawan.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand-800 hover:text-amberborneo-600">
                Buka Katalog &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
                <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                    
                    <!-- Product Image -->
                    <div class="relative overflow-hidden aspect-[4/3] bg-zinc-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                             class="w-full h-full object-cover">
                        
                        <!-- Discount Badge -->
                        @if($product->has_discount)
                            <div class="absolute top-2.5 left-2.5 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow-sm">
                                Diskon {{ $product->discount_percent }}%
                            </div>
                        @endif

                        <!-- Origin Badge -->
                        <div class="absolute bottom-2.5 left-2.5 bg-black/70 text-white text-[10px] px-2 py-0.5 rounded flex items-center gap-1">
                            <i class="fa-solid fa-location-dot text-amber-400"></i>
                            <span class="truncate max-w-[150px]">{{ $product->origin_region }}</span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-amberborneo-600 uppercase">{{ $product->category->name }}</span>
                            <h3 class="text-xs sm:text-sm font-bold text-zinc-900 mt-0.5 line-clamp-2 leading-snug">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-brand-800">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="text-xs text-zinc-500 line-clamp-2 mt-1 leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>

                        <div class="pt-3 mt-3 border-t border-zinc-100">
                            <div class="flex items-baseline justify-between mb-3">
                                <div>
                                    <span class="text-sm font-extrabold text-brand-950">
                                        Rp {{ number_format($product->final_price, 0, ',', '.') }}
                                    </span>
                                    @if($product->has_discount)
                                        <span class="text-[11px] text-zinc-400 line-through ml-1">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[10px] {{ $product->is_in_stock ? 'text-emerald-700 bg-emerald-50' : 'text-rose-700 bg-rose-50' }} px-2 py-0.5 rounded font-semibold">
                                    {{ $product->is_in_stock ? 'Stok: ' . $product->stock : 'Habis' }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="flex-1 text-center py-2 px-3 border border-zinc-200 text-xs font-bold text-zinc-700 hover:bg-zinc-50 rounded-xl transition-colors">
                                    Lihat Detail
                                </a>

                                @if($product->is_in_stock)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="p-2 bg-brand-800 hover:bg-brand-900 text-white rounded-xl transition-colors shadow-sm" title="Tambah ke Keranjang">
                                            <i class="fa-solid fa-cart-plus text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-4 text-center py-8 text-xs text-zinc-500">
                    Belum ada produk yang ditampilkan.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Promo Banner Section -->
@if($activePromotions->count() > 0)
<section class="py-10 bg-amberborneo-50 border-y border-amber-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-1">
                <span class="text-[11px] font-bold text-amberborneo-700 uppercase tracking-wider block">Kupon Hemat</span>
                <h3 class="text-xl sm:text-2xl font-bold text-zinc-900">Potongan Harga Khusus Pembelian Hari Ini</h3>
                <p class="text-xs text-zinc-600">Salin kode kupon berikut dan masukkan saat berada di keranjang belanja:</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @foreach($activePromotions as $promo)
                    <div class="bg-white border border-amber-300 rounded-xl p-3 flex items-center gap-3 shadow-sm">
                        <div>
                            <span class="font-mono text-xs font-bold text-brand-950 block">{{ $promo->code }}</span>
                            <span class="text-[10px] text-zinc-500">{{ $promo->title }}</span>
                        </div>
                        <button onclick="navigator.clipboard.writeText('{{ $promo->code }}'); alert('Kode promo {{ $promo->code }} disalin!');" 
                                class="px-2.5 py-1 bg-brand-800 hover:bg-brand-900 text-white text-[11px] font-bold rounded-lg transition-colors">
                            Salin
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

<!-- Store Story / About Preview -->
<section class="py-14 bg-white border-b border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <div class="lg:col-span-6 space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-amberborneo-600 block">Tentang WeBites</span>
                <h2 class="text-xl sm:text-2xl font-bold text-zinc-900">
                    Menghubungkan Anda dengan Kelezatan Asli Tanah Borneo
                </h2>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                    WeBites hadir untuk memudahkan siapa saja yang rindu atau ingin mencicipi kuliner khas pulau Kalimantan. Kami memilih produk dari sentra penghasil terbaik: amplang ikan pipih asli Sungai Mahakam Samarinda, fermentasi mandai cempedak khas Banjar, kue bingka legit, abon ikan haruan, hingga seduhan kopi Liberika tanah gambut.
                </p>
                <div class="pt-2">
                    <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-xs font-bold text-brand-800 hover:text-amberborneo-600">
                        <span>Baca Selengkapnya Tentang Kami</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                <div class="bg-zinc-50 p-4 rounded-xl border border-zinc-200">
                    <i class="fa-solid fa-award text-brand-700 text-lg mb-2"></i>
                    <h4 class="text-xs font-bold text-zinc-800">Bahan Alami</h4>
                    <p class="text-[11px] text-zinc-500 mt-1">Tanpa bahan pengawet berbahaya, aman dikonsumsi seluruh keluarga.</p>
                </div>
                <div class="bg-zinc-50 p-4 rounded-xl border border-zinc-200">
                    <i class="fa-solid fa-box text-brand-700 text-lg mb-2"></i>
                    <h4 class="text-xs font-bold text-zinc-800">Kemasan Tebal</h4>
                    <p class="text-[11px] text-zinc-500 mt-1">Dipacking dengan bubble wrap tebal dan kardus kuat agar tidak hancur.</p>
                </div>
                <div class="bg-zinc-50 p-4 rounded-xl border border-zinc-200">
                    <i class="fa-solid fa-truck text-brand-700 text-lg mb-2"></i>
                    <h4 class="text-xs font-bold text-zinc-800">Pilihan Kirim</h4>
                    <p class="text-[11px] text-zinc-500 mt-1">Kurir lokal area Kalimantan, ekspedisi reguler, atau ambil di toko.</p>
                </div>
                <div class="bg-zinc-50 p-4 rounded-xl border border-zinc-200">
                    <i class="fa-solid fa-headset text-brand-700 text-lg mb-2"></i>
                    <h4 class="text-xs font-bold text-zinc-800">Admin Siap Bantu</h4>
                    <p class="text-[11px] text-zinc-500 mt-1">Konfirmasi pembayaran dan tanya status pesanan langsung via WhatsApp.</p>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
