@extends('layouts.app')

@section('title', 'Keranjang Belanja - WeBites')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 flex items-center gap-3">
            <i class="fa-solid fa-basket-shopping text-brand-800"></i>
            <span>Keranjang Belanja</span>
        </h1>
        <p class="text-xs text-zinc-500 mt-1">Periksa kembali item oleh-oleh pilihan Anda sebelum melanjutkan ke formulir pemesanan.</p>
    </div>

    @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Cart Items List -->
            <div class="lg:col-span-8 space-y-4">
                <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-sm overflow-hidden">
                    
                    <div class="p-4 sm:p-6 divide-y divide-zinc-100">
                        @foreach($cart as $id => $item)
                            <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                
                                <div class="flex items-center gap-4 min-w-0">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" 
                                         class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover bg-zinc-100 flex-shrink-0 border border-zinc-200">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold text-amberborneo-600 block">{{ $item['origin_region'] ?? 'Kalimantan' }}</span>
                                        <h3 class="text-xs sm:text-sm font-bold text-zinc-900 truncate">
                                            <a href="{{ route('products.show', $item['slug']) }}" class="hover:text-brand-800">
                                                {{ $item['name'] }}
                                            </a>
                                        </h3>
                                        <p class="text-xs font-semibold text-brand-950 mt-1">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-4 w-full sm:w-auto">
                                    <!-- Quantity Controls Form -->
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-zinc-200 rounded-xl bg-zinc-50 overflow-hidden">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        
                                        <!-- Minus button -->
                                        <button type="submit" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}" 
                                                class="w-8 h-8 flex items-center justify-center text-zinc-600 hover:bg-zinc-200 text-xs font-bold transition-colors"
                                                {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                            -
                                        </button>

                                        <span class="w-10 text-center text-xs font-bold text-zinc-800">
                                            {{ $item['quantity'] }}
                                        </span>

                                        <!-- Plus button -->
                                        <button type="submit" name="quantity" value="{{ min($item['stock'], $item['quantity'] + 1) }}" 
                                                class="w-8 h-8 flex items-center justify-center text-zinc-600 hover:bg-zinc-200 text-xs font-bold transition-colors"
                                                {{ $item['quantity'] >= $item['stock'] ? 'disabled' : '' }}>
                                            +
                                        </button>
                                    </form>

                                    <!-- Line Subtotal -->
                                    <div class="text-right min-w-[90px]">
                                        <span class="text-xs sm:text-sm font-extrabold text-brand-950 block">
                                            Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <!-- Delete Item Form -->
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        <button type="submit" class="p-2 text-zinc-400 hover:text-rose-600 transition-colors" title="Hapus dari keranjang">
                                            <i class="fa-regular fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        @endforeach
                    </div>

                    <!-- Cart Footer Actions -->
                    <div class="bg-zinc-50/70 p-4 sm:px-6 border-t border-zinc-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                        <a href="{{ route('products.index') }}" class="text-brand-800 font-bold hover:underline flex items-center gap-1.5">
                            <i class="fa-solid fa-arrow-left"></i> Tambah Produk Lainnya
                        </a>

                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua isi keranjang belanja?');">
                            @csrf
                            <button type="submit" class="text-rose-600 hover:text-rose-700 font-semibold flex items-center gap-1.5">
                                <i class="fa-solid fa-trash"></i> Kosongkan Keranjang
                            </button>
                        </form>
                    </div>

                </div>
            </div>

            <!-- Order Summary & Checkout Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Voucher Input Box -->
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-5 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-700 flex items-center gap-1.5">
                        <i class="fa-solid fa-ticket text-amberborneo-600"></i> Voucher Diskon
                    </h3>

                    @if($coupon)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-3 flex items-center justify-between">
                            <div>
                                <span class="font-mono text-xs font-bold text-emerald-800 block">{{ $coupon['code'] }}</span>
                                <span class="text-[11px] text-emerald-600">Hemat Rp {{ number_format($coupon['discount_amount'], 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('cart.removeCoupon') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.applyCoupon') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Masukkan kode kupon" 
                                   class="flex-1 bg-zinc-50 border border-zinc-200 rounded-xl px-3 py-2 text-xs uppercase font-mono tracking-wider focus:outline-none focus:ring-2 focus:ring-brand-600">
                            <button type="submit" class="px-4 py-2 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl transition-colors">
                                Gunakan
                            </button>
                        </form>
                        <p class="text-[11px] text-zinc-400">Punya kode voucher seperti <strong class="text-zinc-600">BORNEO10</strong>? Terapkan sekarang!</p>
                    @endif
                </div>

                <!-- Summary Box -->
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-zinc-900 border-b border-zinc-100 pb-3">
                        Ringkasan Pembayaran
                    </h3>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-zinc-600">
                            <span>Total Harga Produk</span>
                            <span class="font-semibold text-zinc-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if($discountAmount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Potongan Voucher ({{ $coupon['code'] }})</span>
                                <span class="font-semibold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-zinc-400">
                            <span>Biaya Pengiriman</span>
                            <span class="italic">Dihitung di checkout</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 flex items-baseline justify-between">
                        <span class="text-xs font-bold text-zinc-800">Total Pembayaran</span>
                        <span class="text-xl font-black text-brand-950">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full py-3.5 bg-gradient-to-r from-amberborneo-500 to-amberborneo-600 hover:from-amberborneo-600 hover:to-amberborneo-700 text-white font-bold text-xs sm:text-sm rounded-2xl shadow-lg shadow-amberborneo-500/30 transition-all flex items-center justify-center gap-2 hover:scale-[1.02]">
                        <span>Lanjut ke Checkout</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <div class="text-[11px] text-zinc-400 text-center flex items-center justify-center gap-2 pt-1">
                        <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                        <span>Pembayaran Aman & Bebas Manipulasi</span>
                    </div>
                </div>

            </div>

        </div>
    @else
        <!-- Empty Cart -->
        <div class="bg-white rounded-3xl p-12 border border-zinc-200 text-center max-w-md mx-auto my-12 shadow-sm">
            <div class="w-20 h-20 rounded-3xl bg-amber-50 text-amberborneo-600 flex items-center justify-center text-3xl mx-auto mb-4">
                <i class="fa-solid fa-basket-shopping"></i>
            </div>
            <h2 class="text-lg font-bold text-zinc-900">Keranjang Belanja Masih Kosong</h2>
            <p class="text-xs text-zinc-500 mt-2 leading-relaxed">
                Anda belum menambahkan oleh-oleh khas Kalimantan ke dalam keranjang. Yuk temukan amplang, mandai, dan camilan nikmat lainnya!
            </p>
            <div class="pt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-2xl shadow-md transition-all">
                    <span>Mulai Belanja Sekarang</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
