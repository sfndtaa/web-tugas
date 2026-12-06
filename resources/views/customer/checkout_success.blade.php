@extends('layouts.app')

@section('title', 'Pesanan Berhasil Dibuat - WeBites')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Success Banner -->
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-8 sm:p-10 shadow-lg text-center space-y-6">
        
        <div class="w-20 h-20 bg-emerald-100 text-emerald-700 rounded-3xl flex items-center justify-center text-3xl mx-auto shadow-inner">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <div class="space-y-2">
            <span class="text-xs font-bold text-amberborneo-600 uppercase tracking-widest">Pemesanan Selesai</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900">
                Terima Kasih, Pesanan Anda Berhasil Dibuat!
            </h1>
            <p class="text-xs sm:text-sm text-zinc-500 max-w-md mx-auto leading-relaxed">
                Pesanan oleh-oleh Anda telah kami catat dengan aman di sistem WeBites dan segera diproses oleh tim kami.
            </p>
        </div>

        <!-- Order Code Box -->
        <div class="bg-cream-50 border border-cream-200 rounded-2xl p-5 max-w-md mx-auto flex items-center justify-between gap-4">
            <div class="text-left">
                <span class="text-[11px] text-zinc-500 font-medium">Nomor Kode Pesanan Anda:</span>
                <p class="font-mono text-lg sm:text-xl font-extrabold text-brand-950 tracking-wider">
                    {{ $order->order_code }}
                </p>
            </div>
            <button onclick="navigator.clipboard.writeText('{{ $order->order_code }}'); alert('Kode pesanan {{ $order->order_code }} berhasil disalin!');" 
                    class="p-2.5 bg-white border border-cream-300 text-zinc-700 hover:text-brand-800 rounded-xl transition-colors text-xs font-bold flex items-center gap-1.5 shadow-sm">
                <i class="fa-regular fa-copy"></i>
                <span class="hidden sm:inline">Salin Kode</span>
            </button>
        </div>

        <!-- Payment Instructions (If Bank Transfer) -->
        @if($order->payment_method === 'transfer_bank')
            <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 text-left space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-zinc-800 flex items-center gap-2">
                    <i class="fa-solid fa-building-columns text-brand-700"></i>
                    <span>Instruksi Transfer Pembayaran</span>
                </h3>

                <p class="text-xs text-zinc-600 leading-relaxed">
                    Silakan lakukan transfer sebesar <strong class="text-brand-950 font-extrabold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> ke rekening resmi WeBites di bawah ini:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-white p-3.5 rounded-xl border {{ $order->bank_name === 'BCA' ? 'border-brand-600 ring-2 ring-brand-100' : 'border-zinc-200' }}">
                        <span class="text-xs font-black text-blue-800 block">Bank BCA</span>
                        <span class="font-mono text-xs font-bold text-zinc-900 block mt-1">823-019-2831</span>
                        <span class="text-[10px] text-zinc-400 block mt-0.5">a.n WeBites Borneo</span>
                    </div>

                    <div class="bg-white p-3.5 rounded-xl border {{ $order->bank_name === 'Mandiri' ? 'border-brand-600 ring-2 ring-brand-100' : 'border-zinc-200' }}">
                        <span class="text-xs font-black text-amber-700 block">Bank Mandiri</span>
                        <span class="font-mono text-xs font-bold text-zinc-900 block mt-1">148-00-1928374-1</span>
                        <span class="text-[10px] text-zinc-400 block mt-0.5">a.n WeBites Borneo</span>
                    </div>

                    <div class="bg-white p-3.5 rounded-xl border {{ $order->bank_name === 'BRI' ? 'border-brand-600 ring-2 ring-brand-100' : 'border-zinc-200' }}">
                        <span class="text-xs font-black text-blue-600 block">Bank BRI</span>
                        <span class="font-mono text-xs font-bold text-zinc-900 block mt-1">0123-01-089765-50-2</span>
                        <span class="text-[10px] text-zinc-400 block mt-0.5">a.n WeBites Borneo</span>
                    </div>
                </div>

                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-xs flex items-start gap-2">
                    <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
                    <span>Setelah transfer, Anda dapat mengunggah bukti pembayaran di halaman rincian pesanan atau mengirimkannya ke WhatsApp admin.</span>
                </div>
            </div>
        @else
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-4 text-emerald-900 text-xs text-left flex items-start gap-3">
                <i class="fa-solid fa-hand-holding-dollar text-emerald-600 text-lg mt-0.5"></i>
                <div>
                    <h4 class="font-bold">Metode Pembayaran COD (Bayar di Tempat)</h4>
                    <p class="mt-0.5">Siapkan uang pas sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong> saat kurir mengantarkan pesanan ke alamat Anda.</p>
                </div>
            </div>
        @endif

        <!-- Quick Summary Accordion -->
        <div class="bg-white rounded-2xl border border-zinc-200 p-5 text-left space-y-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-700">Rincian Barang Yang Dipesan</h4>
            <div class="divide-y divide-zinc-100">
                @foreach($order->orderDetails as $item)
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <span class="font-medium text-zinc-800">{{ $item->product_name }} (x{{ $item->quantity }})</span>
                        <span class="font-bold text-zinc-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="pt-2 border-t border-zinc-200 flex justify-between text-xs font-black text-brand-950">
                <span>Total Tagihan:</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-4">
            
            <a href="{{ route('orders.show', $order->order_code) }}" 
               class="w-full sm:w-auto px-6 py-3.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs sm:text-sm rounded-2xl shadow-md transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-receipt"></i>
                <span>Lihat Status & Unggah Bukti</span>
            </a>

            <!-- WhatsApp Confirmation -->
            @php
                $waText = "Halo Admin WeBites Borneo, saya telah membuat pesanan dengan Kode: " . $order->order_code . " atas nama " . $order->customer_name . " dengan total tagihan Rp " . number_format($order->total_amount, 0, ',', '.') . ". Mohon bantuannya untuk memproses pesanan saya.";
                $waUrl = "https://wa.me/6281234567890?text=" . urlencode($waText);
            @endphp
            <a href="{{ $waUrl }}" target="_blank"
               class="w-full sm:w-auto px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm rounded-2xl shadow-md transition-all flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>Konfirmasi via WhatsApp</span>
            </a>

            <a href="{{ route('home') }}" 
               class="w-full sm:w-auto px-5 py-3.5 border border-zinc-200 hover:bg-zinc-50 text-zinc-700 font-bold text-xs rounded-2xl transition-colors">
                Kembali ke Beranda
            </a>

        </div>

    </div>

</div>
@endsection
