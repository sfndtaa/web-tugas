@extends('admin.layouts.app')

@section('page_title', 'Ringkasan Dashboard Utama')

@section('content')
<div class="space-y-8">
    
    <!-- KPI Metrics Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Metric 1: Total Pendapatan -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pendapatan Valid</span>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h3>
                <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1 mt-1">
                    <i class="fa-solid fa-circle-check"></i> Dari pesanan lunas & selesai
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-money-bill-trend-up"></i>
            </div>
        </div>

        <!-- Metric 2: Pesanan Baru (Pending) -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pesanan Baru (Pending)</span>
                <h3 class="text-xl sm:text-2xl font-black text-amber-600">
                    {{ $pendingOrders }}
                </h3>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="text-[10px] text-brand-800 font-bold hover:underline block mt-1">
                    Lihat & konfirmasi &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <!-- Metric 3: Pesanan Diproses -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Sedang Diproses</span>
                <h3 class="text-xl sm:text-2xl font-black text-indigo-600">
                    {{ $processingOrders }}
                </h3>
                <span class="text-[10px] text-slate-400 block mt-1">Total {{ $totalOrders }} pesanan masuk</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>

        <!-- Metric 4: Total Produk Terdaftar -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Katalog Produk</span>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900">
                    {{ $totalProducts }}
                </h3>
                <span class="text-[10px] text-slate-400 block mt-1">{{ $totalCustomers }} pelanggan terdata</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-800 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>

    </div>

    <!-- Charts Row (Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Daily Sales Trend (7 Days) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Tren Penjualan Harian (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-400">Total nominal transaksi pesanan valid per hari</p>
                </div>
                <span class="text-xs font-bold text-brand-800 bg-brand-50 px-3 py-1 rounded-xl">
                    Live Data MySQL
                </span>
            </div>

            <div class="h-64">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>

        <!-- Monthly Sales Bar (This Year) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Performa Bulanan</h3>
                    <p class="text-xs text-slate-400">Tahun {{ date('Y') }}</p>
                </div>
            </div>

            <div class="h-64">
                <canvas id="monthlySalesChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Tables Row: Low Stock Alert & Best Sellers -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Low Stock Alert Table -->
        <div class="lg:col-span-6 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-rose-500 animate-ping"></div>
                    <h3 class="text-sm font-extrabold text-slate-900">Peringatan Stok Menipis</h3>
                </div>
                <a href="{{ route('admin.inventory.index', ['stock_status' => 'low']) }}" class="text-xs font-bold text-brand-800 hover:underline">
                    Kelola Stok &rarr;
                </a>
            </div>

            @if($lowStockProducts->count() > 0)
                <div class="divide-y divide-slate-100">
                    @foreach($lowStockProducts as $prod)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-slate-800 truncate">{{ $prod->name }}</h4>
                                    <span class="text-[10px] text-slate-400">{{ $prod->category->name }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $prod->stock <= 0 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                    Sisa {{ $prod->stock }} unit
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-xs text-slate-400">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl mb-1 block"></i>
                    Semua stok produk saat ini dalam kondisi aman di atas batas minimum.
                </div>
            @endif
        </div>

        <!-- Best Sellers -->
        <div class="lg:col-span-6 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-fire text-amber-500"></i>
                    <h3 class="text-sm font-extrabold text-slate-900">Produk Terlaris Borneo</h3>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-brand-800 hover:underline">
                    Katalog &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach($bestSellers as $bProd)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $bProd->image_url }}" alt="{{ $bProd->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                            <div class="min-w-0">
                                <h4 class="font-bold text-slate-800 truncate">{{ $bProd->name }}</h4>
                                <span class="text-[11px] font-black text-brand-950">Rp {{ number_format($bProd->final_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="bg-amber-50 text-amber-800 border border-amber-200 font-bold px-2.5 py-1 rounded-lg text-[11px]">
                                {{ $bProd->sold_count }} Terjual
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Recent Transactions Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-brand-800"></i>
                <span>Transaksi & Pesanan Terbaru</span>
            </h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-brand-800 hover:underline">
                Lihat Semua Pesanan &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Kode Pesanan</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status Pesanan</th>
                        <th class="py-3 px-4">Pembayaran</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">
                                {{ $order->order_code }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-slate-400">{{ $order->customer_phone }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-4 font-black text-slate-900">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->payment_status_badge_class }}">
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 rounded-lg font-bold text-[11px] transition-colors">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-slate-400">Belum ada transaksi di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    // 1. Daily Sales Chart
    const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: @json($dailyLabels),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($dailyRevenues),
                borderColor: '#266948',
                backgroundColor: 'rgba(38, 105, 72, 0.1)',
                fill: true,
                tension: 0.3,
                borderWidth: 2,
                pointBackgroundColor: '#f37513',
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(val) {
                            return 'Rp ' + (val / 1000) + 'k';
                        }
                    }
                }
            }
        }
    });

    // 2. Monthly Sales Chart
    const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: @json($monthlyLabels),
            datasets: [{
                label: 'Omset Bulanan',
                data: @json($monthlyRevenues),
                backgroundColor: '#f37513',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(val) {
                            return (val / 1000) + 'k';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
