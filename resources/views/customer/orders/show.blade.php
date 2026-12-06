@extends('layouts.app')

@section('title', 'Rincian Pesanan ' . $order->order_code . ' - WeBites')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-zinc-500 mb-1 font-medium">
                <a href="{{ route('home') }}" class="hover:text-brand-800">Beranda</a>
                <span>/</span>
                <a href="{{ route('orders.tracking') }}" class="hover:text-brand-800">Lacak Pesanan</a>
                <span>/</span>
                <span class="text-zinc-800 font-bold font-mono">{{ $order->order_code }}</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900">
                Rincian Pesanan
            </h1>
        </div>

        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-700 font-bold text-xs rounded-xl transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Bukti</span>
            </button>
            <a href="{{ route('orders.tracking') }}" class="px-4 py-2.5 border border-zinc-200 hover:bg-zinc-50 text-zinc-700 font-bold text-xs rounded-xl transition-colors">
                Kembali
            </a>
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 sm:p-10 shadow-sm space-y-8">
        
        <!-- Header Info -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-zinc-100 gap-4">
            <div>
                <span class="text-[11px] text-zinc-400 font-medium">Kode Pesanan:</span>
                <p class="font-mono text-xl font-black text-brand-950">{{ $order->order_code }}</p>
                <span class="text-xs text-zinc-500">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WITA</span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-black border {{ $order->status_badge_class }}">
                    {{ $order->status_label }}
                </span>
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->payment_status_badge_class }}">
                    {{ $order->payment_status_label }}
                </span>
            </div>
        </div>

        <!-- Customer & Delivery Info Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-cream-50/50 p-6 rounded-2xl border border-cream-200/70 text-xs">
            <div class="space-y-1.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amberborneo-700 block">Informasi Penerima</span>
                <strong class="text-zinc-900 font-extrabold text-sm block">{{ $order->customer_name }}</strong>
                <p class="text-zinc-600"><i class="fa-solid fa-phone mr-1 text-zinc-400"></i> {{ $order->customer_phone }}</p>
                @if($order->customer_email)
                    <p class="text-zinc-600"><i class="fa-solid fa-envelope mr-1 text-zinc-400"></i> {{ $order->customer_email }}</p>
                @endif
                <p class="text-zinc-700 mt-2 leading-relaxed bg-white p-3 rounded-xl border border-cream-200">
                    <i class="fa-solid fa-location-dot text-brand-700 mr-1"></i> {{ $order->shipping_address }}
                </p>
            </div>

            <div class="space-y-1.5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amberborneo-700 block">Metode Layanan</span>
                <p class="text-zinc-700"><strong>Pengiriman:</strong> {{ $order->shipping_method }}</p>
                <p class="text-zinc-700">
                    <strong>Pembayaran:</strong> 
                    {{ $order->payment_method === 'cod' ? 'COD (Bayar di Tempat)' : 'Transfer Bank ' . ($order->bank_name ?? '') }}
                </p>
                @if($order->notes)
                    <p class="text-zinc-600 italic bg-white p-3 rounded-xl border border-cream-200 mt-2">
                        "{{ $order->notes }}"
                    </p>
                @endif
            </div>
        </div>

        <!-- Order Items Table -->
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-400 mb-3">Daftar Produk Pesanan</h3>
            <div class="border border-zinc-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-zinc-50 border-b border-zinc-200 text-zinc-500 font-bold">
                        <tr>
                            <th class="py-3 px-4">Nama Produk</th>
                            <th class="py-3 px-4 text-center">Harga Satuan</th>
                            <th class="py-3 px-4 text-center">Jumlah</th>
                            <th class="py-3 px-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach($order->orderDetails as $detail)
                            <tr>
                                <td class="py-3.5 px-4 font-bold text-zinc-900">
                                    {{ $detail->product_name }}
                                </td>
                                <td class="py-3.5 px-4 text-center text-zinc-600">
                                    Rp {{ number_format($detail->price, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-zinc-800">
                                    {{ $detail->quantity }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-brand-950">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Price Breakdown -->
            <div class="mt-4 space-y-2 text-xs max-w-xs ml-auto text-right">
                <div class="flex justify-between text-zinc-600">
                    <span>Subtotal Produk:</span>
                    <span class="font-semibold text-zinc-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700">
                        <span>Potongan Diskon:</span>
                        <span class="font-semibold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-zinc-600">
                    <span>Biaya Ongkir:</span>
                    <span class="font-semibold text-emerald-600">Rp 0 (Gratis)</span>
                </div>
                <div class="pt-2 border-t border-zinc-200 flex justify-between text-sm font-black text-brand-950">
                    <span>Total Pembayaran:</span>
                    <span class="text-base text-brand-950">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Verification & Upload Proof Section (If Transfer) -->
        @if($order->payment_method === 'transfer_bank')
            <div class="pt-6 border-t border-zinc-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-700 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-brand-700"></i>
                    <span>Bukti Pembayaran Transfer</span>
                </h3>

                @if($order->payment && $order->payment->payment_proof)
                    <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $order->payment->proof_url }}" alt="Bukti Transfer" class="w-16 h-16 rounded-xl object-cover border border-zinc-300">
                            <div>
                                <span class="text-xs font-bold text-zinc-800 block">Bukti Transfer Berhasil Diunggah</span>
                                <span class="text-[11px] text-zinc-500">Status verifikasi: <strong>{{ ucfirst($order->payment->status) }}</strong></span>
                            </div>
                        </div>

                        <div>
                            @if($order->payment->status === 'verified')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-800 font-bold text-xs rounded-full">
                                    <i class="fa-solid fa-check"></i> Pembayaran Terverifikasi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-100 text-amber-800 font-bold text-xs rounded-full">
                                    <i class="fa-solid fa-clock"></i> Menunggu Verifikasi Admin
                                </span>
                            @endif
                        </div>
                    </div>
                @else
                    <!-- Upload Form -->
                    <div class="bg-amber-50/60 border border-amber-200/80 rounded-2xl p-5 space-y-3">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-cloud-arrow-up text-amberborneo-600 text-lg mt-0.5"></i>
                            <div>
                                <h4 class="text-xs font-bold text-zinc-900">Unggah Bukti Struk / Screenshot Transfer</h4>
                                <p class="text-[11px] text-zinc-500 mt-0.5">Format file: JPG, PNG, atau WEBP (Maksimal 3MB). Admin akan segera memverifikasi pesanan Anda.</p>
                            </div>
                        </div>

                        <form action="{{ route('orders.uploadProof', $order->order_code) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3 pt-2">
                            @csrf
                            <input type="file" name="payment_proof" accept="image/*" required
                                   class="block w-full text-xs text-zinc-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-800 file:text-white hover:file:bg-brand-900 cursor-pointer">
                            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors whitespace-nowrap">
                                Upload Sekarang
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif

    </div>

</div>
@endsection
