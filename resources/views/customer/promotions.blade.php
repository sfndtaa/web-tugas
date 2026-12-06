@extends('layouts.app')

@section('title', 'Kupon & Promo Spesial Oleh-Oleh Borneo - WeBites')

@section('content')
<!-- Header Banner -->
<div class="bg-gradient-to-r from-amberborneo-600 via-amberborneo-500 to-amberborneo-700 text-white py-14 border-b border-amberborneo-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
        <span class="inline-block bg-white text-amberborneo-800 text-xs font-black px-3.5 py-1 rounded-full uppercase tracking-wider">
            Penawaran Menarik
        </span>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight">Kupon & Promo Spesial Borneo</h1>
        <p class="text-xs sm:text-sm text-amber-50 max-w-xl mx-auto leading-relaxed">
            Dapatkan potongan harga istimewa untuk pembelian aneka oleh-oleh khas Kalimantan. Salin kode kupon dan gunakan saat proses checkout!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
    
    <!-- Active Coupons Grid -->
    <div>
        <div class="flex items-center gap-2 mb-6">
            <i class="fa-solid fa-ticket text-amberborneo-600 text-xl"></i>
            <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-900">Voucher Aktif Siap Digunakan</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($promotions as $promo)
                <div class="bg-white rounded-3xl border-2 border-dashed border-amberborneo-300 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-[10px] font-black rounded-lg uppercase">
                                {{ $promo->discount_type === 'percentage' ? 'Diskon ' . (int)$promo->discount_value . '%' : 'Potongan Rp ' . number_format($promo->discount_value, 0, ',', '.') }}
                            </span>
                            <span class="text-[11px] text-zinc-400 font-medium">
                                Digunakan {{ $promo->usage_count }}x
                            </span>
                        </div>

                        <div>
                            <h3 class="text-base font-extrabold text-zinc-900">{{ $promo->title }}</h3>
                            <p class="text-xs text-zinc-500 mt-1 leading-relaxed">{{ $promo->description }}</p>
                        </div>

                        <div class="space-y-1 text-xs text-zinc-600 pt-2 border-t border-zinc-100">
                            <p>• Minimal Belanja: <strong>Rp {{ number_format($promo->min_spend, 0, ',', '.') }}</strong></p>
                            @if($promo->max_discount)
                                <p>• Maksimal Diskon: <strong>Rp {{ number_format($promo->max_discount, 0, ',', '.') }}</strong></p>
                            @endif
                            @if($promo->end_date)
                                <p>• Berlaku Hingga: <strong>{{ \Carbon\Carbon::parse($promo->end_date)->translatedFormat('d F Y') }}</strong></p>
                            @else
                                <p>• Berlaku: <strong>Selama Persediaan Ada</strong></p>
                            @endif
                        </div>
                    </div>

                    <!-- Coupon Code Card -->
                    <div class="mt-6 pt-4 border-t border-dashed border-zinc-200 flex items-center justify-between gap-3">
                        <div class="bg-zinc-100 rounded-xl px-3 py-2 font-mono font-black text-sm text-brand-950 tracking-wider">
                            {{ $promo->code }}
                        </div>
                        <button onclick="navigator.clipboard.writeText('{{ $promo->code }}'); alert('Kode promo {{ $promo->code }} berhasil disalin!');" 
                                class="px-4 py-2 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl transition-colors shadow-sm flex items-center gap-1.5">
                            <i class="fa-regular fa-copy"></i>
                            <span>Salin Kode</span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-10 text-xs text-zinc-500">
                    Saat ini belum ada promo kupon yang aktif.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Products with Discount -->
    @if($discountedProducts->count() > 0)
        <div>
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-percent text-rose-500 text-xl"></i>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-900">Produk Dengan Potongan Harga Langsung</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand-800 hover:underline">
                    Semua Produk &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($discountedProducts as $product)
                    <div class="bg-white rounded-3xl overflow-hidden border border-zinc-200/80 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div class="relative aspect-[4/3] bg-zinc-100 overflow-hidden">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            <div class="absolute top-3 left-3 bg-rose-500 text-white text-[10px] font-black px-2.5 py-1 rounded-full shadow-sm">
                                Hemat {{ $product->discount_percent }}%
                            </div>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-amberborneo-600 uppercase">{{ $product->category->name }}</span>
                                <h3 class="text-xs font-bold text-zinc-900 truncate mt-1">
                                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-brand-800">{{ $product->name }}</a>
                                </h3>
                            </div>
                            <div class="flex items-center justify-between mt-3 pt-2 border-t border-zinc-100">
                                <div>
                                    <span class="text-xs font-black text-brand-950 block">Rp {{ number_format($product->final_price, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-zinc-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('products.show', $product->slug) }}" class="text-xs text-brand-800 font-bold hover:underline">Beli &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Terms and Conditions -->
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 sm:p-8 space-y-3">
        <h3 class="text-sm font-bold text-zinc-900 flex items-center gap-2">
            <i class="fa-solid fa-circle-question text-brand-700"></i>
            <span>Syarat & Ketentuan Penggunaan Voucher Promo</span>
        </h3>
        <ul class="list-disc list-inside text-xs text-zinc-500 space-y-1.5 leading-relaxed pl-1">
            <li>Kupon voucher hanya berlaku untuk transaksi belanja di website resmi WeBites.</li>
            <li>Setiap kupon memiliki ketentuan minimal pembelanjaan produk sesuai yang tertera pada kartu voucher.</li>
            <li>Kupon dimasukkan pada formulir keranjang belanja sebelum melanjutkan ke proses checkout pembayaran.</li>
            <li>Diskon kupon tidak dapat diuangkan atau digabungkan dengan promo sejenis dalam satu transaksi yang sama.</li>
            <li>WeBites berhak membatalkan penggunaan kupon jika ditemukan indikasi kecurangan atau pelanggaran syarat ketentuan.</li>
        </ul>
    </div>

</div>
@endsection
