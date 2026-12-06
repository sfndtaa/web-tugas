<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | WeBites Borneo Store Manager</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f2fbf5',
                            100: '#e1f6e8',
                            200: '#c5ebd3',
                            300: '#99d9b4',
                            400: '#64be8d',
                            500: '#3fa270',
                            600: '#2e8358',
                            700: '#266948',
                            800: '#21543b',
                            900: '#1c4532',
                            950: '#0b261b',
                        },
                        amberborneo: {
                            500: '#f37513',
                            600: '#e45a0b',
                            700: '#bd420b',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
    </style>
    @stack('styles')
</head>
<body class="flex min-h-screen bg-slate-50 antialiased selection:bg-brand-600 selection:text-white">

    <!-- Sidebar -->
    <aside class="w-64 bg-brand-950 text-white flex-shrink-0 flex flex-col justify-between hidden md:flex border-r border-brand-900 shadow-xl">
        <div>
            <!-- Admin Brand Header -->
            <div class="h-20 flex items-center px-6 border-b border-brand-900/80 gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amberborneo-500 to-amberborneo-700 flex items-center justify-center text-white shadow-md">
                    <i class="fa-solid fa-leaf text-lg"></i>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-white block leading-none">
                        We<span class="text-amber-400">Bites</span>
                    </span>
                    <span class="text-[9px] font-bold uppercase tracking-widest text-emerald-300 block mt-1">
                        Admin Management
                    </span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1.5 text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-gauge-high text-base w-5"></i>
                    <span>Dashboard Utama</span>
                </a>

                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.products.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-boxes-stacked text-base w-5"></i>
                    <span>Manajemen Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-layer-group text-base w-5"></i>
                    <span>Kategori Produk</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" 
                   class="flex items-center justify-between px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-shopping-bag text-base w-5"></i>
                        <span>Manajemen Pesanan</span>
                    </div>
                    @php $pendingCount = \App\Models\Order::where('status', 'pending')->count(); @endphp
                    @if($pendingCount > 0)
                        <span id="sidebarOrderBadge" class="bg-amber-500 text-white font-black text-[10px] px-2 py-0.5 rounded-full animate-pulse">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.inventory.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.inventory.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-warehouse text-base w-5"></i>
                    <span>Manajemen Stok</span>
                </a>

                <a href="{{ route('admin.customers.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.customers.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-users text-base w-5"></i>
                    <span>Data Pelanggan</span>
                </a>

                <a href="{{ route('admin.promotions.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.promotions.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-ticket text-base w-5"></i>
                    <span>Promo & Voucher</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.reports.*') ? 'bg-brand-800 text-amber-300 shadow-sm' : 'text-zinc-300 hover:bg-brand-900 hover:text-white' }}">
                    <i class="fa-solid fa-chart-line text-base w-5"></i>
                    <span>Laporan & Analitik</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-brand-900/80">
            <a href="{{ route('home') }}" target="_blank" 
               class="flex items-center justify-center gap-2 w-full py-2.5 px-3 bg-brand-900/70 hover:bg-brand-900 text-emerald-200 text-xs font-semibold rounded-xl transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                <span>Lihat Website Toko</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-slate-200/80 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            
            <div class="flex items-center gap-4">
                <!-- Mobile Toggle -->
                <button type="button" onclick="document.getElementById('mobileSidebar').classList.toggle('hidden')" class="md:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>

                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">@yield('page_title', 'Dashboard')</h2>
                    <span class="text-[11px] text-slate-400 hidden sm:block">Kelola persediaan, transaksi, dan laporan WeBites</span>
                </div>
            </div>

            <!-- Topbar Right Actions -->
            <div class="flex items-center gap-3 sm:gap-4">
                
                <!-- Polling Notification Pill -->
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" id="topbarPendingLink" 
                   class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 rounded-xl text-xs font-bold transition-colors">
                    <i class="fa-solid fa-bell text-amber-600"></i>
                    <span><strong id="topbarPendingCount">{{ $pendingCount }}</strong> Pesanan Baru</span>
                </a>

                <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>

                <!-- Admin Profile Menu -->
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-brand-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <span class="text-xs font-bold text-slate-800 block truncate max-w-[120px]">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] text-brand-700 font-bold block">Administrator</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors" title="Keluar">
                            <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                        </button>
                    </form>
                </div>

            </div>

        </header>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileSidebar" class="hidden md:hidden bg-brand-950 text-white p-4 space-y-2 border-b border-brand-900">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Dashboard Utama</a>
            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.products.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Manajemen Produk</a>
            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.categories.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Kategori Produk</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.orders.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Manajemen Pesanan</a>
            <a href="{{ route('admin.inventory.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.inventory.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Manajemen Stok</a>
            <a href="{{ route('admin.customers.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.customers.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Data Pelanggan</a>
            <a href="{{ route('admin.promotions.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.promotions.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Promo & Voucher</a>
            <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('admin.reports.*') ? 'bg-brand-800 text-amber-300' : 'text-zinc-300' }}">Laporan & Analitik</a>
            <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2 text-xs font-bold text-amber-300 border-t border-brand-900 mt-2">Buka Website Publik &rarr;</a>
        </div>

        <!-- Global Flash Alerts -->
        <div class="px-4 sm:px-8 pt-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                        <span class="text-xs font-bold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                        <span class="text-xs font-bold">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-info text-blue-600 text-base"></i>
                        <span class="text-xs font-bold">{{ session('info') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl mb-4 text-xs">
                    <h4 class="font-bold flex items-center gap-1.5"><i class="fa-solid fa-xmark"></i> Terjadi kesalahan input:</h4>
                    <ul class="list-disc list-inside mt-1 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Content Body -->
        <main class="p-4 sm:p-8 flex-1">
            @yield('content')
        </main>

        <!-- Admin Footer -->
        <footer class="p-4 sm:px-8 border-t border-slate-200 bg-white text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-2">
            <p>&copy; {{ date('Y') }} WeBites Borneo Store Manager. Database Integrated.</p>
            <p>Versi Sistem: 1.0 (Laravel 12 & MySQL)</p>
        </footer>

    </div>

    <!-- Polling Script for Real-Time Order Badge Updates (Requirement Section 11) -->
    <script>
        function checkNewOrders() {
            fetch("{{ route('admin.api.polling') }}")
                .then(res => res.json())
                .then(data => {
                    const topbarCount = document.getElementById('topbarPendingCount');
                    if (topbarCount) {
                        topbarCount.textContent = data.pending_count;
                    }
                    const sidebarBadge = document.getElementById('sidebarOrderBadge');
                    if (sidebarBadge) {
                        sidebarBadge.textContent = data.pending_count;
                        sidebarBadge.style.display = data.pending_count > 0 ? 'inline-block' : 'none';
                    }
                })
                .catch(err => console.error('Polling error:', err));
        }
        // Poll every 15 seconds
        setInterval(checkNewOrders, 15000);
    </script>
    @stack('scripts')
</body>
</html>
