<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan WeBites ({{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }})</title>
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
<body class="bg-slate-100 p-4 sm:p-10 text-slate-800 text-xs">

    <!-- Print Control Bar -->
    <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('admin.reports.index') }}" class="font-bold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Dashboard Laporan
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl shadow-md transition-all flex items-center gap-2">
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    <!-- Printable Report Sheet -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-3xl shadow-lg border border-slate-200 space-y-6">
        
        <!-- Header -->
        <div class="flex justify-between items-start pb-6 border-b-2 border-slate-800">
            <div>
                <h1 class="text-2xl font-black text-emerald-950">We<span class="text-amber-500">Bites</span></h1>
                <p class="font-bold text-emerald-800 uppercase tracking-widest text-[11px]">Taste the Best of Borneo</p>
                <p class="text-slate-500 mt-1">Sistem Informasi Penjualan Oleh-Oleh Khas Kalimantan</p>
            </div>
            <div class="text-right">
                <h2 class="text-base font-extrabold uppercase text-slate-900">LAPORAN REKAPITULASI PENJUALAN</h2>
                <p class="text-slate-600 mt-0.5">Periode: <strong>{{ $startDate->translatedFormat('d M Y') }}</strong> s/d <strong>{{ $endDate->translatedFormat('d M Y') }}</strong></p>
                <p class="text-slate-400 text-[10px] mt-1">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WITA</p>
            </div>
        </div>

        <!-- Metric Summary -->
        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div>
                <span class="text-slate-500 block">Total Omset Pendapatan Riil (Lunas & Selesai):</span>
                <span class="text-lg font-black text-emerald-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">Total Jumlah Transaksi Selesai:</span>
                <span class="text-lg font-black text-slate-900">{{ $totalOrders }} Pesanan</span>
            </div>
        </div>

        <!-- Top Selling Section -->
        <div>
            <h3 class="font-bold uppercase text-slate-700 mb-2 border-b border-slate-200 pb-1">
                Daftar Produk Terlaris Periode Ini
            </h3>
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 font-bold border-b border-slate-200">
                        <th class="py-2 px-3">No</th>
                        <th class="py-2 px-3">Nama Produk</th>
                        <th class="py-2 px-3 text-center">Unit Terjual</th>
                        <th class="py-2 px-3 text-right">Akumulasi Nilai Penjualan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($topProducts as $i => $tp)
                        <tr>
                            <td class="py-2 px-3 text-slate-400">{{ $i + 1 }}</td>
                            <td class="py-2 px-3 font-bold text-slate-800">{{ $tp->product_name }}</td>
                            <td class="py-2 px-3 text-center font-bold text-slate-900">{{ $tp->total_qty }} unit</td>
                            <td class="py-2 px-3 text-right font-black text-slate-900">Rp {{ number_format($tp->total_sales, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-3 text-center text-slate-400">Tidak ada penjualan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Order Ledger -->
        <div>
            <h3 class="font-bold uppercase text-slate-700 mb-2 border-b border-slate-200 pb-1">
                Daftar Rincian Transaksi
            </h3>
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 font-bold border-b border-slate-200">
                        <th class="py-2 px-3">Kode Pesanan</th>
                        <th class="py-2 px-3">Tanggal</th>
                        <th class="py-2 px-3">Nama Pelanggan</th>
                        <th class="py-2 px-3">Metode Bayar</th>
                        <th class="py-2 px-3 text-right">Total Transaksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $ord)
                        <tr>
                            <td class="py-2 px-3 font-mono font-bold text-slate-900">{{ $ord->order_code }}</td>
                            <td class="py-2 px-3 text-slate-600">{{ $ord->created_at->format('d/m/Y') }}</td>
                            <td class="py-2 px-3 font-semibold text-slate-800">{{ $ord->customer_name }}</td>
                            <td class="py-2 px-3 uppercase text-slate-600">{{ $ord->payment_method }}</td>
                            <td class="py-2 px-3 text-right font-black text-slate-900">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-3 text-center text-slate-400">Tidak ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signatures -->
        <div class="pt-8 border-t border-slate-200 grid grid-cols-2 text-center text-slate-700">
            <div>
                <p class="text-slate-400">Mengetahui,</p>
                <p class="font-bold mt-1">Pemilik Toko WeBites</p>
                <div class="h-16"></div>
                <p class="font-bold underline">( Owner WeBites Borneo )</p>
            </div>
            <div>
                <p class="text-slate-400">Dibuat Oleh,</p>
                <p class="font-bold mt-1">Staf Pengelola Sistem</p>
                <div class="h-16"></div>
                <p class="font-bold underline">( Petugas Administrasi )</p>
            </div>
        </div>

    </div>

</body>
</html>
