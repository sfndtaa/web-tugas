@extends('admin.layouts.app')

@section('page_title', 'Kelola Pesanan #' . $order->order_code)

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    
    <!-- Top Action Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-brand-800 font-bold hover:underline">
                    &larr; Kembali ke Daftar Pesanan
                </a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 font-mono">
                Pesanan #{{ $order->order_code }}
            </h1>
            <span class="text-xs text-slate-400">Dibuat pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WITA</span>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" 
               class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Invoice Resmi</span>
            </a>
        </div>
    </div>

    <!-- Main Grid: Left Order Items & Proof, Right Status Updaters -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left Column: Details -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Customer & Shipping Box -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2.5">
                    Informasi Pembeli & Pengiriman
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 font-medium">Nama Pelanggan:</span>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $order->customer_name }}</p>
                        <p class="text-slate-600 mt-1"><i class="fa-solid fa-phone text-slate-400 mr-1"></i> {{ $order->customer_phone }}</p>
                        @if($order->customer_email)
                            <p class="text-slate-600"><i class="fa-solid fa-envelope text-slate-400 mr-1"></i> {{ $order->customer_email }}</p>
                        @endif
                    </div>

                    <div>
                        <span class="text-slate-400 font-medium">Metode & Alamat Kirim:</span>
                        <p class="font-bold text-slate-800 mt-0.5">{{ $order->shipping_method }}</p>
                        <p class="text-slate-600 mt-1 bg-slate-50 p-2.5 rounded-xl border border-slate-200/80 leading-relaxed">
                            {{ $order->shipping_address }}
                        </p>
                    </div>

                    @if($order->notes)
                        <div class="sm:col-span-2 bg-amber-50/60 border border-amber-200/80 p-3 rounded-xl text-amber-900 text-xs">
                            <span class="font-bold block">Catatan Khusus dari Pelanggan:</span>
                            <span class="italic">"{{ $order->notes }}"</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2.5">
                    Rincian Produk Pesanan
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-2.5 px-3">Nama Produk (Snapshot)</th>
                                <th class="py-2.5 px-3 text-center">Harga Satuan</th>
                                <th class="py-2.5 px-3 text-center">Qty</th>
                                <th class="py-2.5 px-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->orderDetails as $detail)
                                <tr>
                                    <td class="py-3 px-3 font-bold text-slate-800">
                                        {{ $detail->product_name }}
                                    </td>
                                    <td class="py-3 px-3 text-center text-slate-600">
                                        Rp {{ number_format($detail->price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 text-center font-bold text-slate-900">
                                        {{ $detail->quantity }}
                                    </td>
                                    <td class="py-3 px-3 text-right font-black text-slate-900">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Financial Breakdown -->
                <div class="space-y-2 text-xs border-t border-slate-100 pt-4 max-w-xs ml-auto text-right">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal:</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon Voucher:</span>
                            <span class="font-semibold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600">
                        <span>Biaya Pengiriman:</span>
                        <span class="font-semibold text-emerald-600">Gratis (Rp 0)</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-black text-brand-950">
                        <span>Total Tagihan:</span>
                        <span class="text-base text-brand-950">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Proof Box (If uploaded) -->
            @if($order->payment && $order->payment->payment_proof)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Bukti Transfer Pembayaran dari Pelanggan
                    </h3>
                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        <a href="{{ $order->payment->proof_url }}" target="_blank" class="block border border-slate-300 rounded-2xl overflow-hidden hover:opacity-90 transition-opacity">
                            <img src="{{ $order->payment->proof_url }}" alt="Bukti Transfer" class="w-48 h-48 object-cover">
                        </a>
                        <div class="space-y-1.5 text-xs text-slate-600">
                            <p><strong>Metode:</strong> {{ strtoupper($order->payment->payment_method) }} ({{ $order->bank_name ?? '' }})</p>
                            <p><strong>Nominal:</strong> Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</p>
                            <p><strong>Status Bukti:</strong> <span class="font-bold">{{ ucfirst($order->payment->status) }}</span></p>
                            @if($order->payment->verified_at)
                                <p class="text-emerald-700"><strong>Diverifikasi pada:</strong> {{ $order->payment->verified_at->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                            <a href="{{ $order->payment->proof_url }}" target="_blank" class="inline-block mt-2 text-brand-800 font-bold hover:underline">
                                <i class="fa-solid fa-up-right-from-square mr-1"></i> Buka Gambar Ukuran Penuh
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column: Status Controls -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Update Order Status Box -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center justify-between">
                    <span>Status Pesanan</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                        {{ $order->status_label }}
                    </span>
                </h3>

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Ubah Status Menjadi:</label>
                        <select name="status" id="orderStatusSelect" onchange="toggleCancelReasonInput()" 
                                class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-700">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>1. Menunggu Konfirmasi</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>2. Dikonfirmasi</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>3. Sedang Diproses</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>4. Siap / Dikirim</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>5. Selesai</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>X. Dibatalkan</option>
                        </select>
                    </div>

                    <!-- Cancel Reason (Conditional) -->
                    <div id="cancelReasonDiv" class="{{ $order->status === 'cancelled' ? '' : 'hidden' }} space-y-1">
                        <label class="block text-xs font-bold text-rose-700">Alasan Pembatalan:</label>
                        <textarea name="cancel_reason" rows="2" placeholder="Contoh: Stok rusak, atau dibatalkan atas permintaan pembeli" 
                                  class="w-full bg-rose-50/50 border border-rose-200 text-xs rounded-xl p-2.5 focus:outline-none focus:ring-2 focus:ring-rose-500">{{ $order->cancel_reason }}</textarea>
                        <span class="text-[10px] text-slate-500 block">
                            *Jika dibatalkan, kuantitas stok produk akan otomatis dikembalikan ke inventori database.
                        </span>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors">
                        Perbarui Status Pesanan
                    </button>
                </form>
            </div>

            <!-- Update Payment Status Box -->
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center justify-between">
                    <span>Status Pembayaran</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->payment_status_badge_class }}">
                        {{ $order->payment_status_label }}
                    </span>
                </h3>

                <form action="{{ route('admin.orders.updatePaymentStatus', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Ubah Status Bayar:</label>
                        <select name="payment_status" class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-700">
                            <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Lunas (Terverifikasi)</option>
                            <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Dikembalikan (Refund)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Verifikasi:</label>
                        <input type="text" name="payment_notes" value="{{ $order->payment->notes ?? '' }}" placeholder="Contoh: Dana masuk rekening BCA" 
                               class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors">
                        Perbarui Status Pembayaran
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function toggleCancelReasonInput() {
        const sel = document.getElementById('orderStatusSelect');
        const div = document.getElementById('cancelReasonDiv');
        if (sel.value === 'cancelled') {
            div.classList.remove('hidden');
        } else {
            div.classList.add('hidden');
        }
    }
</script>
@endpush
@endsection
