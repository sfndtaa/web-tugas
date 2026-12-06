@extends('admin.layouts.app')

@section('page_title', 'Laporan & Analitik Penjualan')

@section('content')
<div class="space-y-6">
    
    <!-- Filter Period Header -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <span class="text-xs font-bold text-amberborneo-600 uppercase tracking-widest block mb-1">Periode Laporan</span>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $periodLabel }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">Analisis omset riil dari pesanan lunas dan selesai (bebas pesanan batal).</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="period" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 text-xs font-bold rounded-xl px-3.5 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-700">
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari Ini</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </form>

            <a href="{{ route('admin.reports.print', ['start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]) }}" target="_blank"
               class="px-5 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    <!-- Financial Performance Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-slate-400 block mb-1">Total Pendapatan Riil</span>
            <h3 class="text-2xl font-black text-slate-900">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h3>
            <span class="text-[10px] text-emerald-600 font-bold block mt-1"><i class="fa-solid fa-check-circle mr-0.5"></i> Hanya pesanan selesai & lunas</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-slate-400 block mb-1">Total Transaksi</span>
            <h3 class="text-2xl font-black text-slate-900">
                {{ $totalTransactions }} pesanan
            </h3>
            <span class="text-[10px] text-slate-500 block mt-1">Sukses: {{ $successfulTransactions }} | Batal: {{ $cancelledTransactions }}</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-slate-400 block mb-1">Rata-Rata Belanja (AOV)</span>
            <h3 class="text-2xl font-black text-slate-900">
                Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
            </h3>
            <span class="text-[10px] text-slate-400 block mt-1">Per transaksi pelanggan</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold uppercase text-slate-400 block mb-1">Tingkat Keberhasilan</span>
            <h3 class="text-2xl font-black text-brand-800">
                {{ $totalTransactions > 0 ? round(($successfulTransactions / $totalTransactions) * 100, 1) : 0 }}%
            </h3>
            <span class="text-[10px] text-slate-400 block mt-1">Rasio pemenuhan pesanan</span>
        </div>

    </div>

    <!-- Chart -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Grafik Tren Penjualan Periode Ini</h3>
                <p class="text-xs text-slate-400">Total pendapatan per interval waktu</p>
            </div>
            <span class="text-xs font-bold text-brand-800 bg-brand-50 px-3 py-1 rounded-xl">
                Statistik Otentik
            </span>
        </div>

        <div class="h-72">
            <canvas id="reportChart"></canvas>
        </div>
    </div>

    <!-- Top Selling vs Slow Moving Products -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Top Selling -->
        <div class="lg:col-span-6 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-trophy text-amber-500"></i>
                <span>5 Produk Terlaris Periode Ini</span>
            </h3>

            <div class="divide-y divide-slate-100">
                @forelse($topProducts as $idx => $tp)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 font-black text-[11px] flex items-center justify-center">
                                {{ $idx + 1 }}
                            </span>
                            <span class="font-bold text-slate-800">{{ $tp->product_name }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-slate-900 block">{{ $tp->total_qty }} terjual</span>
                            <span class="text-[10px] text-slate-400">Rp {{ number_format($tp->total_sales, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada penjualan produk pada periode ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Slow Moving Products -->
        <div class="lg:col-span-6 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-chart-line-down text-slate-400"></i>
                <span>Produk Perlu Promosi Lebih (Penjualan Rendah)</span>
            </h3>

            <div class="divide-y divide-slate-100">
                @foreach($allProducts as $ap)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-slate-800 block">{{ $ap->name }}</span>
                            <span class="text-[10px] text-slate-400">Stok tersisa: {{ $ap->stock }} unit</span>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded text-[11px]">
                                {{ $ap->sold_count }} Terjual
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    const ctx = document.getElementById('reportChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Omset Penjualan (Rp)',
                data: @json($chartRevenues),
                backgroundColor: '#266948',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(c) {
                            return 'Rp ' + c.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) {
                            return 'Rp ' + (v / 1000) + 'k';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
