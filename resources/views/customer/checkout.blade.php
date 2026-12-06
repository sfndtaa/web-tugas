@extends('layouts.app')

@section('title', 'Checkout Pemesanan - WeBites')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 flex items-center gap-3">
            <i class="fa-solid fa-credit-card text-brand-800"></i>
            <span>Checkout Pemesanan</span>
        </h1>
        <p class="text-xs text-zinc-500 mt-1">Lengkapi data pengiriman dan pilih metode pembayaran untuk memproses pesanan Anda.</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Checkout Inputs -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- Section 1: Customer & Address Information -->
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm space-y-4">
                    <h2 class="text-sm font-extrabold text-zinc-900 flex items-center gap-2 border-b border-zinc-100 pb-3">
                        <span class="w-6 h-6 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs">1</span>
                        <span>Informasi Penerima & Alamat Pengiriman</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Lengkap Penerima <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required
                                   placeholder="Contoh: Budi Pratama"
                                   class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone ?? '') }}" required
                                   placeholder="Contoh: 081234567890"
                                   class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                            <span class="text-[10px] text-zinc-400 mt-1 block">Digunakan untuk konfirmasi pesanan & resi.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1.5">Email (Opsional)</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}"
                                   placeholder="nama@email.com"
                                   class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-zinc-700 mb-1.5">Alamat Lengkap Pengiriman <span class="text-rose-500">*</span></label>
                            <textarea name="shipping_address" rows="3" required
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota/kabupaten, dan patokan..."
                                      class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">{{ old('shipping_address', $user->address ?? '') }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-zinc-700 mb-1.5">Catatan Pesanan Khusus (Opsional)</label>
                            <input type="text" name="notes" value="{{ old('notes') }}"
                                   placeholder="Contoh: Tolong bungkus terpisah untuk oleh-oleh mertua..."
                                   class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Shipping Method -->
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm space-y-4">
                    <h2 class="text-sm font-extrabold text-zinc-900 flex items-center gap-2 border-b border-zinc-100 pb-3">
                        <span class="w-6 h-6 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs">2</span>
                        <span>Metode Pengiriman / Pengambilan</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="border-2 border-brand-800 bg-brand-50/50 rounded-2xl p-4 cursor-pointer flex flex-col justify-between hover:bg-brand-50 transition-colors relative has-[:checked]:border-brand-800 has-[:checked]:bg-brand-50">
                            <input type="radio" name="shipping_method" value="Kurir Toko (Area Lokal)" checked class="hidden peer">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fa-solid fa-motorcycle text-brand-800 text-lg"></i>
                                <span class="w-4 h-4 rounded-full border-2 border-brand-800 peer-checked:bg-brand-800 peer-checked:ring-2 peer-checked:ring-offset-1 peer-checked:ring-brand-800"></span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-zinc-900">Kurir Toko</h4>
                                <p class="text-[11px] text-zinc-500 mt-0.5">Pengiriman cepat area lokal Kalimantan</p>
                            </div>
                        </label>

                        <label class="border-2 border-zinc-200 rounded-2xl p-4 cursor-pointer flex flex-col justify-between hover:bg-zinc-50 transition-colors relative has-[:checked]:border-brand-800 has-[:checked]:bg-brand-50">
                            <input type="radio" name="shipping_method" value="Ekspedisi Reguler (JNE/J&T/SiCepat)" class="hidden peer">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fa-solid fa-truck-fast text-brand-800 text-lg"></i>
                                <span class="w-4 h-4 rounded-full border-2 border-zinc-300 peer-checked:bg-brand-800"></span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-zinc-900">Ekspedisi Nasional</h4>
                                <p class="text-[11px] text-zinc-500 mt-0.5">JNE, J&T, SiCepat ke seluruh nusantara</p>
                            </div>
                        </label>

                        <label class="border-2 border-zinc-200 rounded-2xl p-4 cursor-pointer flex flex-col justify-between hover:bg-zinc-50 transition-colors relative has-[:checked]:border-brand-800 has-[:checked]:bg-brand-50">
                            <input type="radio" name="shipping_method" value="Ambil di Toko (Pickup)" class="hidden peer">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fa-solid fa-store text-brand-800 text-lg"></i>
                                <span class="w-4 h-4 rounded-full border-2 border-zinc-300 peer-checked:bg-brand-800"></span>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-zinc-900">Ambil di Toko</h4>
                                <p class="text-[11px] text-zinc-500 mt-0.5">Pickup langsung di gerai WeBites</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Section 3: Payment Method -->
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm space-y-4">
                    <h2 class="text-sm font-extrabold text-zinc-900 flex items-center gap-2 border-b border-zinc-100 pb-3">
                        <span class="w-6 h-6 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs">3</span>
                        <span>Metode Pembayaran</span>
                    </h2>

                    <div class="space-y-3">
                        <!-- Option A: Transfer Bank -->
                        <div class="border-2 border-zinc-200 rounded-2xl p-4 transition-all has-[:checked]:border-brand-800 has-[:checked]:bg-brand-50/40">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="radio" name="payment_method" value="transfer_bank" checked onchange="toggleBankOptions(true)"
                                       class="mt-1 text-brand-800 focus:ring-brand-700">
                                <div class="flex-1">
                                    <span class="text-xs font-bold text-zinc-900 block">Transfer Bank Manual (BCA, Mandiri, BRI)</span>
                                    <span class="text-[11px] text-zinc-500 block mt-0.5">Transfer langsung ke rekening resmi toko dengan konfirmasi otomatis oleh admin.</span>
                                    
                                    <!-- Bank Selection Dropdown -->
                                    <div id="bankSelectorContainer" class="mt-3 grid grid-cols-3 gap-2">
                                        <label class="border border-zinc-200 bg-white rounded-xl p-2.5 text-center cursor-pointer hover:border-brand-600 transition-colors has-[:checked]:border-brand-800 has-[:checked]:bg-brand-100/50">
                                            <input type="radio" name="bank_name" value="BCA" checked class="hidden">
                                            <span class="text-xs font-black text-blue-800 block">BCA</span>
                                            <span class="text-[10px] text-zinc-500">823-019-2831</span>
                                        </label>
                                        <label class="border border-zinc-200 bg-white rounded-xl p-2.5 text-center cursor-pointer hover:border-brand-600 transition-colors has-[:checked]:border-brand-800 has-[:checked]:bg-brand-100/50">
                                            <input type="radio" name="bank_name" value="Mandiri" class="hidden">
                                            <span class="text-xs font-black text-amber-700 block">Mandiri</span>
                                            <span class="text-[10px] text-zinc-500">148-00-1928374-1</span>
                                        </label>
                                        <label class="border border-zinc-200 bg-white rounded-xl p-2.5 text-center cursor-pointer hover:border-brand-600 transition-colors has-[:checked]:border-brand-800 has-[:checked]:bg-brand-100/50">
                                            <input type="radio" name="bank_name" value="BRI" class="hidden">
                                            <span class="text-xs font-black text-blue-600 block">BRI</span>
                                            <span class="text-[10px] text-zinc-500">0123-01-089765-50-2</span>
                                        </label>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Option B: COD -->
                        <div class="border-2 border-zinc-200 rounded-2xl p-4 transition-all has-[:checked]:border-brand-800 has-[:checked]:bg-brand-50/40">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="radio" name="payment_method" value="cod" onchange="toggleBankOptions(false)"
                                       class="mt-1 text-brand-800 focus:ring-brand-700">
                                <div>
                                    <span class="text-xs font-bold text-zinc-900 block">Bayar di Tempat (COD)</span>
                                    <span class="text-[11px] text-zinc-500 block mt-0.5">Bayar tunai kepada kurir saat pesanan oleh-oleh tiba di lokasi Anda.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Order Review & Submit -->
            <div class="lg:col-span-5 space-y-6">
                
                <div class="bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-zinc-900 border-b border-zinc-100 pb-3 flex items-center justify-between">
                        <span>Ringkasan Pesanan</span>
                        <a href="{{ route('cart.index') }}" class="text-xs text-brand-800 font-bold hover:underline">
                            Ubah
                        </a>
                    </h3>

                    <!-- Mini Cart List -->
                    <div class="divide-y divide-zinc-100 max-h-64 overflow-y-auto pr-1">
                        @foreach($cart as $item)
                            <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded-xl object-cover bg-zinc-100 border border-zinc-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-bold text-zinc-900 truncate">{{ $item['name'] }}</h4>
                                        <span class="text-[11px] text-zinc-500">{{ $item['quantity'] }}x @ Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-brand-950 flex-shrink-0">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Cost Breakdown -->
                    <div class="space-y-2 text-xs border-t border-zinc-100 pt-4">
                        <div class="flex justify-between text-zinc-600">
                            <span>Subtotal Belanja</span>
                            <span class="font-semibold text-zinc-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if($discountAmount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Diskon Kupon ({{ $coupon['code'] }})</span>
                                <span class="font-semibold">- Rp {{ number_format($discountAmount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-zinc-600">
                            <span>Biaya Pengiriman</span>
                            <span class="font-semibold text-emerald-600">Gratis (Promo Borneo)</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 flex items-baseline justify-between">
                        <span class="text-xs font-bold text-zinc-800">Total Akhir</span>
                        <span class="text-2xl font-black text-brand-950">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitOrderBtn"
                            class="w-full py-4 bg-gradient-to-r from-amberborneo-500 to-amberborneo-600 hover:from-amberborneo-600 hover:to-amberborneo-700 text-white font-bold text-sm rounded-2xl shadow-lg shadow-amberborneo-500/30 transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>Kirim Pesanan Sekarang</span>
                    </button>

                    <p class="text-[11px] text-zinc-400 text-center leading-relaxed">
                        Dengan menekan tombol di atas, Anda menyetujui pemrosesan pesanan dan data Anda disimpan secara aman di sistem WeBites.
                    </p>
                </div>

            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
    function toggleBankOptions(show) {
        const container = document.getElementById('bankSelectorContainer');
        if (show) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }

    document.getElementById('checkoutForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitOrderBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Memproses Pesanan...';
    });
</script>
@endpush
@endsection
