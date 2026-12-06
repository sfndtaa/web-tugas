@extends('layouts.app')

@section('title', 'Lacak Pesanan Oleh-Oleh - WeBites')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="text-center max-w-xl mx-auto mb-10 space-y-2">
        <span class="text-xs font-bold text-amberborneo-600 uppercase tracking-widest">Tracking Pengiriman</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900">
            Lacak Status Pesanan Anda
        </h1>
        <p class="text-xs text-zinc-500 leading-relaxed">
            Masukkan kode unik pesanan yang Anda terima saat checkout beserta nomor telepon yang terdaftar untuk memeriksa perkembangan pesanan secara real-time.
        </p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 sm:p-8 shadow-sm mb-10">
        <form action="{{ route('orders.tracking') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-6">
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Kode Pesanan (Wajib)</label>
                <div class="relative">
                    <input type="text" name="order_code" value="{{ request('order_code') }}" required
                           placeholder="Contoh: WB-20261117-0001"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-2xl pl-10 pr-3.5 py-3 font-mono uppercase focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-receipt absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div class="sm:col-span-4">
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nomor HP / WhatsApp (Opsional)</label>
                <div class="relative">
                    <input type="text" name="phone" value="{{ request('phone') }}" 
                           placeholder="0812xxxx"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-2xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-phone absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full py-3 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-2xl shadow-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Lacak</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Result Area -->
    @if($order)
        <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-md p-6 sm:p-10 space-y-8 animate-fade-in">
            
            <!-- Header Summary -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-zinc-100 gap-4">
                <div>
                    <span class="text-[11px] text-zinc-400 font-medium">Status Pesanan:</span>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-black border {{ $order->status_badge_class }}">
                            {{ $order->status_label }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->payment_status_badge_class }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </div>
                </div>

                <div class="text-left sm:text-right">
                    <span class="text-[11px] text-zinc-400 font-medium">Kode Pesanan:</span>
                    <p class="font-mono text-base font-extrabold text-brand-950">{{ $order->order_code }}</p>
                    <span class="text-[11px] text-zinc-500">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WITA</span>
                </div>
            </div>

            <!-- Stepper Timeline -->
            @php
                $steps = [
                    'pending' => ['title' => 'Menunggu Konfirmasi', 'icon' => 'fa-clock'],
                    'confirmed' => ['title' => 'Dikonfirmasi', 'icon' => 'fa-check-double'],
                    'processing' => ['title' => 'Sedang Diproses', 'icon' => 'fa-box-open'],
                    'shipped' => ['title' => 'Siap / Dikirim', 'icon' => 'fa-truck-fast'],
                    'completed' => ['title' => 'Selesai', 'icon' => 'fa-house-circle-check'],
                ];
                $statusOrder = ['pending', 'confirmed', 'processing', 'shipped', 'completed'];
                $currentIndex = array_search($order->status, $statusOrder);
                $isCancelled = $order->status === 'cancelled';
            @endphp

            @if($isCancelled)
                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-rose-800 text-xs flex items-start gap-3">
                    <i class="fa-solid fa-ban text-rose-600 text-lg mt-0.5"></i>
                    <div>
                        <h4 class="font-bold">Pesanan Ini Telah Dibatalkan</h4>
                        <p class="mt-0.5">Alasan: {{ $order->cancel_reason ?? 'Dibatalkan oleh admin / sistem' }}.</p>
                    </div>
                </div>
            @else
                <div class="py-4">
                    <div class="relative flex items-center justify-between">
                        <!-- Progress Line -->
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-zinc-200 w-full z-0"></div>
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-brand-700 transition-all z-0" 
                             style="width: {{ $currentIndex !== false ? ($currentIndex / (count($statusOrder) - 1)) * 100 : 0 }}%;"></div>

                        @foreach($statusOrder as $idx => $st)
                            @php
                                $isDone = $currentIndex !== false && $idx <= $currentIndex;
                                $isCurrent = $currentIndex !== false && $idx === $currentIndex;
                            @endphp
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-sm
                                    {{ $isDone ? 'bg-brand-800 text-white' : 'bg-white border-2 border-zinc-200 text-zinc-400' }}
                                    {{ $isCurrent ? 'ring-4 ring-brand-100 scale-110' : '' }}">
                                    <i class="fa-solid {{ $steps[$st]['icon'] }}"></i>
                                </div>
                                <span class="hidden sm:block text-[11px] font-semibold mt-2 max-w-[80px] text-center {{ $isDone ? 'text-zinc-800 font-bold' : 'text-zinc-400' }}">
                                    {{ $steps[$st]['title'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Customer & Shipping Snapshot -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-zinc-50 rounded-2xl p-5 border border-zinc-200/80 text-xs">
                <div>
                    <span class="text-zinc-400 font-medium block">Penerima & Pengiriman:</span>
                    <strong class="text-zinc-800 font-bold block mt-0.5">{{ $order->customer_name }} ({{ $order->customer_phone }})</strong>
                    <p class="text-zinc-600 mt-1 leading-relaxed">{{ $order->shipping_address }}</p>
                    <span class="inline-block mt-2 bg-zinc-200 text-zinc-700 text-[10px] font-semibold px-2 py-0.5 rounded">
                        {{ $order->shipping_method }}
                    </span>
                </div>

                <div>
                    <span class="text-zinc-400 font-medium block">Metode Pembayaran:</span>
                    <strong class="text-zinc-800 font-bold block mt-0.5">
                        {{ $order->payment_method === 'cod' ? 'COD (Bayar di Tempat)' : 'Transfer Bank ' . ($order->bank_name ?? '') }}
                    </strong>
                    <span class="text-zinc-500 block mt-1">Total Tagihan: <strong class="text-brand-950 font-black text-sm">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></span>
                    
                    @if($order->payment_status === 'unpaid' && $order->payment_method === 'transfer_bank')
                        <div class="mt-3">
                            <a href="{{ route('orders.show', $order->order_code) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amberborneo-500 text-white font-bold text-[11px] rounded-lg shadow-sm hover:bg-amberborneo-600 transition-colors">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span>Unggah Bukti Transfer</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Link -->
            <div class="text-center pt-2">
                <a href="{{ route('orders.show', $order->order_code) }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 bg-brand-800 hover:bg-brand-900 text-white text-xs font-bold rounded-2xl shadow-sm transition-all">
                    <span>Lihat Rincian Lengkap & Struk Pesanan</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    @elseif($searched)
        <!-- Search Not Found -->
        <div class="bg-white rounded-3xl p-10 border border-zinc-200 text-center max-w-md mx-auto shadow-sm">
            <div class="w-16 h-16 rounded-3xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h3 class="text-base font-bold text-zinc-900">Pesanan Tidak Ditemukan</h3>
            <p class="text-xs text-zinc-500 mt-1 leading-relaxed">
                Mohon pastikan format kode pesanan yang Anda masukkan benar (contoh: <strong>WB-20261117-0001</strong>).
            </p>
        </div>
    @endif

</div>
@endsection
