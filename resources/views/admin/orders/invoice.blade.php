<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_code }} - WeBites Borneo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-4 sm:p-10 text-slate-800">

    <!-- Print Control Bar -->
    <div class="max-w-3xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Detail Pesanan
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-md transition-all flex items-center gap-2">
            <span>Cetak Invoice (PDF / Kertas)</span>
        </button>
    </div>

    <!-- Invoice Sheet (A4 Proportion) -->
    <div class="max-w-3xl mx-auto bg-white p-8 sm:p-12 rounded-3xl shadow-lg border border-slate-200">
        
        <!-- Header -->
        <div class="flex justify-between items-start pb-8 border-b-2 border-slate-100">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-emerald-950">We<span class="text-amber-500">Bites</span></h1>
                <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-widest mt-0.5">Taste the Best of Borneo</p>
                <div class="text-[11px] text-slate-500 mt-2 space-y-0.5">
                    <p>Jl. Mulawarman No. 45, Samarinda, Kalimantan Timur</p>
                    <p>WhatsApp: +62 812-3456-7890 | Email: support@webites.id</p>
                </div>
            </div>

            <div class="text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">FAKTUR / INVOICE RESMI</span>
                <p class="text-lg font-mono font-black text-slate-900 mt-0.5">{{ $order->order_code }}</p>
                <p class="text-xs text-slate-500 mt-1">Tanggal: {{ $order->created_at->translatedFormat('d F Y') }}</p>
                
                <div class="mt-3">
                    @if($order->payment_status === 'paid')
                        <span class="inline-block border-2 border-emerald-600 text-emerald-700 font-black text-xs px-3 py-1 rounded-lg uppercase tracking-wider rotate-[-3deg]">
                            LUNAS / PAID
                        </span>
                    @else
                        <span class="inline-block border-2 border-amber-500 text-amber-700 font-black text-xs px-3 py-1 rounded-lg uppercase tracking-wider">
                            MENUNGGU PEMBAYARAN
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer & Delivery -->
        <div class="grid grid-cols-2 gap-8 py-6 text-xs border-b border-slate-100">
            <div>
                <span class="font-bold text-slate-400 uppercase tracking-wider block mb-1">Ditujukan Kepada:</span>
                <p class="font-extrabold text-sm text-slate-900">{{ $order->customer_name }}</p>
                <p class="text-slate-600 mt-0.5">{{ $order->customer_phone }}</p>
                @if($order->customer_email)
                    <p class="text-slate-600">{{ $order->customer_email }}</p>
                @endif
                <p class="text-slate-700 mt-2 leading-relaxed bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    {{ $order->shipping_address }}
                </p>
            </div>

            <div class="space-y-2 text-right">
                <div>
                    <span class="font-bold text-slate-400 uppercase tracking-wider block">Metode Pengiriman:</span>
                    <p class="font-bold text-slate-800">{{ $order->shipping_method }}</p>
                </div>
                <div>
                    <span class="font-bold text-slate-400 uppercase tracking-wider block">Metode Pembayaran:</span>
                    <p class="font-bold text-slate-800">
                        {{ $order->payment_method === 'cod' ? 'COD (Bayar di Tempat)' : 'Transfer Bank ' . ($order->bank_name ?? '') }}
                    </p>
                </div>
                <div>
                    <span class="font-bold text-slate-400 uppercase tracking-wider block">Status Pesanan:</span>
                    <p class="font-bold text-slate-800">{{ $order->status_label }}</p>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="py-6">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b-2 border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                        <th class="py-2.5">No</th>
                        <th class="py-2.5">Nama Produk</th>
                        <th class="py-2.5 text-center">Harga Satuan</th>
                        <th class="py-2.5 text-center">Jumlah</th>
                        <th class="py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->orderDetails as $idx => $item)
                        <tr>
                            <td class="py-3 text-slate-400">{{ $idx + 1 }}</td>
                            <td class="py-3 font-bold text-slate-900">{{ $item->product_name }}</td>
                            <td class="py-3 text-center text-slate-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3 text-center font-bold text-slate-800">{{ $item->quantity }}</td>
                            <td class="py-3 text-right font-black text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <div class="mt-6 border-t border-slate-200 pt-4 space-y-1.5 text-xs max-w-xs ml-auto text-right">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Produk:</span>
                    <span class="font-semibold text-slate-800">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-bold">
                        <span>Diskon Voucher:</span>
                        <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Ongkos Kirim:</span>
                    <span class="font-semibold text-emerald-700">Rp 0 (Gratis)</span>
                </div>
                <div class="pt-2 border-t-2 border-slate-800 flex justify-between text-sm font-black text-slate-950">
                    <span>Total Pembayaran:</span>
                    <span class="text-base">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer / Signatures -->
        <div class="pt-10 border-t border-slate-200 grid grid-cols-2 items-end text-xs">
            <div>
                <p class="font-bold text-slate-800">Catatan Toko:</p>
                <p class="text-slate-500 text-[11px] mt-0.5">Simpan invoice ini sebagai bukti transaksi resmi WeBites.</p>
                <p class="text-slate-400 text-[10px] mt-2">Dicetak secara digital oleh Sistem Informasi WeBites Borneo.</p>
            </div>

            <div class="text-right space-y-12">
                <div>
                    <span class="text-slate-400 text-[11px]">Hormat kami,</span>
                    <p class="font-bold text-slate-800 mt-1">WeBites Store Management</p>
                </div>
                <div>
                    <p class="font-bold text-slate-900 border-t border-slate-300 inline-block pt-1 px-4">( Petugas Administrasi )</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
