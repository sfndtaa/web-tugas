@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - WeBites')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 flex items-center gap-3">
                <i class="fa-solid fa-clock-rotate-left text-brand-800"></i>
                <span>Riwayat Pesanan Saya</span>
            </h1>
            <p class="text-xs text-zinc-500 mt-1">Daftar transaksi dan pemesanan oleh-oleh yang pernah Anda lakukan di WeBites.</p>
        </div>

        <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center gap-2 self-start sm:self-auto">
            <i class="fa-solid fa-basket-shopping"></i>
            <span>Belanja Lagi</span>
        </a>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $ord)
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm hover:shadow-md transition-shadow">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-zinc-100 gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-800 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-box"></i>
                            </div>
                            <div>
                                <span class="font-mono text-sm font-extrabold text-brand-950">{{ $ord->order_code }}</span>
                                <span class="text-[11px] text-zinc-400 block">{{ $ord->created_at->translatedFormat('d M Y, H:i') }} WITA</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $ord->status_badge_class }}">
                                {{ $ord->status_label }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $ord->payment_status_badge_class }}">
                                {{ $ord->payment_status_label }}
                            </span>
                        </div>
                    </div>

                    <!-- Order Item Snapshot List -->
                    <div class="py-4 space-y-2 text-xs">
                        @foreach($ord->orderDetails as $item)
                            <div class="flex items-center justify-between text-zinc-700">
                                <span class="font-medium truncate max-w-sm">{{ $item->product_name }}</span>
                                <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer: Total & Action -->
                    <div class="pt-4 border-t border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="text-zinc-500">Total Pembayaran:</span>
                            <span class="text-base font-black text-brand-950 ml-1">
                                Rp {{ number_format($ord->total_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('orders.show', $ord->order_code) }}" class="px-4 py-2 bg-brand-800 hover:bg-brand-900 text-white font-bold rounded-xl transition-colors">
                                Rincian & Status &rarr;
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach

            <div class="mt-8 flex justify-center">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 border border-zinc-200 text-center max-w-md mx-auto my-8 shadow-sm">
            <div class="w-16 h-16 rounded-3xl bg-amber-50 text-amberborneo-600 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="text-base font-bold text-zinc-900">Belum Ada Riwayat Pesanan</h3>
            <p class="text-xs text-zinc-500 mt-1 leading-relaxed">
                Anda belum pernah melakukan pemesanan di WeBites. Jelajahi katalog dan nikmati aneka oleh-oleh khas Borneo sekarang!
            </p>
            <div class="pt-5">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-800 text-white text-xs font-bold rounded-xl hover:bg-brand-900 transition-colors">
                    <span>Mulai Belanja</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
