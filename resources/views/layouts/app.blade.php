<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WeBites - Taste the Best of Borneo') | Oleh-Oleh Khas Kalimantan</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS (CDN for guaranteed local Laragon rendering + custom config) -->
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
                            950: '#0b261b', // Deep Forest Borneo Green
                        },
                        amberborneo: {
                            50: '#fffaf0',
                            100: '#feeed4',
                            200: '#fdd9a7',
                            300: '#fbbd71',
                            400: '#f79738',
                            500: '#f37513',
                            600: '#e45a0b',
                            700: '#bd420b',
                            800: '#963411',
                            900: '#792d12',
                        },
                        cream: {
                            50: '#fefdfb',
                            100: '#fcf8f2',
                            200: '#f8f0e3',
                            300: '#f1e4ce',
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #faf8f5;
            color: #27272a;
        }
        .pattern-borneo {
            background-color: #0b261b;
            background-image: radial-gradient(#266948 0.75px, transparent 0.75px), radial-gradient(#266948 0.75px, #0b261b 0.75px);
            background-size: 30px 30px;
            background-position: 0 0, 15px 15px;
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen bg-[#FAF8F5] text-zinc-800 antialiased selection:bg-brand-500 selection:text-white">

    <!-- Top Announcement Bar -->
    <div class="bg-brand-950 text-cream-200 text-xs py-2 px-4 border-b border-brand-900/50">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2">
                <span class="bg-amberborneo-500 text-white font-bold text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider">Promo</span>
                <span>Gunakan kode voucher <strong class="text-amber-300 font-mono tracking-wider">BORNEO10</strong> untuk diskon 10%!</span>
            </div>
            <div class="flex items-center gap-4 text-xs font-medium text-emerald-300/80">
                <a href="{{ route('orders.tracking') }}" class="hover:text-amber-300 transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-truck-fast"></i> Lacak Pesanan
                </a>
                <span class="text-brand-700">•</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-location-dot"></i> Kalimantan, Indonesia</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-sm border-b border-zinc-100 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <!-- Logo & Brand -->
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-800 to-brand-950 flex items-center justify-center text-white shadow-md shadow-brand-900/20 group-hover:scale-105 transition-transform duration-300">
                            <i class="fa-solid fa-leaf text-amberborneo-400 text-xl"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-extrabold tracking-tight text-brand-950 block leading-none">
                                We<span class="text-amberborneo-500">Bites</span>
                            </span>
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-brand-700 block mt-1">
                                Borneo Authentic Taste
                            </span>
                        </div>
                    </a>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                        <a href="{{ route('home') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('home') ? 'text-brand-800 bg-brand-50' : 'text-zinc-600 hover:text-brand-800 hover:bg-zinc-50' }}">
                            Beranda
                        </a>
                        <a href="{{ route('products.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('products.*') ? 'text-brand-800 bg-brand-50' : 'text-zinc-600 hover:text-brand-800 hover:bg-zinc-50' }}">
                            Katalog Produk
                        </a>
                        <a href="{{ route('promotions.index') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('promotions.*') ? 'text-brand-800 bg-brand-50' : 'text-zinc-600 hover:text-brand-800 hover:bg-zinc-50' }}">
                            Promo Spesial
                        </a>
                        <a href="{{ route('about') }}" class="px-3.5 py-2 text-sm font-semibold rounded-xl transition-colors {{ request()->routeIs('about') ? 'text-brand-800 bg-brand-50' : 'text-zinc-600 hover:text-brand-800 hover:bg-zinc-50' }}">
                            Tentang Kami
                        </a>
                    </nav>
                </div>

                <!-- Right Actions: Search, Cart, User -->
                <div class="flex items-center gap-3">
                    <!-- Search Bar (Desktop) -->
                    <form action="{{ route('products.index') }}" method="GET" class="hidden lg:flex items-center relative w-60">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari amplang, mandai..." 
                               class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-full pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-zinc-400 text-xs"></i>
                    </form>

                    <!-- Cart Button with Live Badge -->
                    @php
                        $cartItems = session('cart', []);
                        $cartCount = array_sum(array_column($cartItems, 'quantity'));
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 text-zinc-700 hover:text-brand-800 hover:bg-brand-50 rounded-xl transition-colors" title="Keranjang Belanja">
                        <i class="fa-solid fa-basket-shopping text-xl"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-amberborneo-500 text-white font-bold text-[11px] w-5 h-5 rounded-full flex items-center justify-center shadow-sm animate-pulse">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Account / Login Button -->
                    @auth
                        <div class="relative" id="userMenuDropdown">
                            <button onclick="toggleUserDropdown()" class="flex items-center gap-2 py-1.5 px-3 rounded-xl border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 transition-colors">
                                <div class="w-7 h-7 rounded-full bg-brand-800 text-white flex items-center justify-center font-bold text-xs uppercase">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="hidden sm:inline text-xs font-semibold text-zinc-700 max-w-[100px] truncate">
                                    {{ Auth::user()->name }}
                                </span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-zinc-400"></i>
                            </button>

                            <div id="userDropdownMenu" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-zinc-100 py-2 z-50">
                                <div class="px-4 py-2 border-b border-zinc-100">
                                    <p class="text-xs font-bold text-zinc-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-zinc-500 truncate">{{ Auth::user()->email }}</p>
                                    @if(Auth::user()->isAdmin())
                                        <span class="inline-block mt-1 bg-brand-100 text-brand-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Administrator</span>
                                    @else
                                        <span class="inline-block mt-1 bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Pelanggan WeBites</span>
                                    @endif
                                </div>

                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-brand-800 hover:bg-brand-50 transition-colors">
                                        <i class="fa-solid fa-gauge text-brand-600"></i> Dashboard Admin
                                    </a>
                                @endif

                                <a href="{{ route('orders.myOrders') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50 transition-colors">
                                    <i class="fa-solid fa-clock-rotate-left text-zinc-400"></i> Riwayat Pesanan
                                </a>

                                <a href="{{ route('orders.tracking') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50 transition-colors">
                                    <i class="fa-solid fa-truck text-zinc-400"></i> Lacak Pengiriman
                                </a>

                                <div class="border-t border-zinc-100 my-1"></div>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors text-left">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar (Logout)
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-xs font-bold text-zinc-700 hover:text-brand-800 px-3 py-2 rounded-xl hover:bg-zinc-100 transition-colors">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center justify-center text-xs font-bold text-white bg-brand-800 hover:bg-brand-900 px-4 py-2.5 rounded-xl shadow-sm transition-all hover:shadow-brand-800/20">
                                Daftar
                            </a>
                        </div>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 text-zinc-600 hover:text-brand-800 rounded-xl hover:bg-zinc-100">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobileMenu" class="hidden md:hidden border-t border-zinc-100 py-4 px-2 space-y-2">
                <form action="{{ route('products.index') }}" method="GET" class="relative mb-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari oleh-oleh khas Kalimantan..." 
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-600">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-zinc-400 text-xs"></i>
                </form>

                <a href="{{ route('home') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl {{ request()->routeIs('home') ? 'bg-brand-50 text-brand-800' : 'text-zinc-700 hover:bg-zinc-50' }}">
                    <i class="fa-solid fa-house w-6 text-brand-700"></i> Beranda
                </a>
                <a href="{{ route('products.index') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl {{ request()->routeIs('products.*') ? 'bg-brand-50 text-brand-800' : 'text-zinc-700 hover:bg-zinc-50' }}">
                    <i class="fa-solid fa-boxes-stacked w-6 text-brand-700"></i> Katalog Produk
                </a>
                <a href="{{ route('promotions.index') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl {{ request()->routeIs('promotions.*') ? 'bg-brand-50 text-brand-800' : 'text-zinc-700 hover:bg-zinc-50' }}">
                    <i class="fa-solid fa-tags w-6 text-brand-700"></i> Promo Spesial
                </a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl {{ request()->routeIs('about') ? 'bg-brand-50 text-brand-800' : 'text-zinc-700 hover:bg-zinc-50' }}">
                    <i class="fa-solid fa-circle-info w-6 text-brand-700"></i> Tentang Kami
                </a>
                <a href="{{ route('orders.tracking') }}" class="block px-3 py-2 text-sm font-semibold rounded-xl text-zinc-700 hover:bg-zinc-50">
                    <i class="fa-solid fa-truck-fast w-6 text-brand-700"></i> Lacak Pesanan
                </a>
            </div>
        </div>
    </header>

    <!-- Global Toast / Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-2xl flex items-center justify-between shadow-sm animate-fade-in mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-check text-sm"></i>
                    </div>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl flex items-center justify-between shadow-sm animate-fade-in mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    </div>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3.5 rounded-2xl flex items-center justify-between shadow-sm animate-fade-in mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-info text-sm"></i>
                    </div>
                    <p class="text-sm font-medium">{{ session('info') }}</p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-700 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl shadow-sm mb-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold">Harap periksa kesalahan input berikut:</h4>
                        <ul class="list-disc list-inside text-xs mt-1 space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content Yield -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-brand-950 text-zinc-300 mt-20 pt-16 pb-8 border-t border-brand-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-brand-900/80">

                <!-- Col 1: Brand Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-amberborneo-500 to-amberborneo-700 flex items-center justify-center text-white shadow-md">
                            <i class="fa-solid fa-leaf text-lg"></i>
                        </div>
                        <span class="text-2xl font-black tracking-tight text-white">We<span class="text-amberborneo-400">Bites</span></span>
                    </div>
                    <p class="text-xs leading-relaxed text-zinc-400 max-w-sm">
                        Taste the Best of Borneo. Platform e-commerce dan sistem informasi pemesanan oleh-oleh khas Kalimantan terpercaya, menghadirkan kekayaan kuliner warisan nusantara langsung ke rumah Anda.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="#" class="w-9 h-9 rounded-xl bg-brand-900 hover:bg-amberborneo-500 text-white flex items-center justify-center transition-colors text-sm"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-brand-900 hover:bg-amberborneo-500 text-white flex items-center justify-center transition-colors text-sm"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-brand-900 hover:bg-amberborneo-500 text-white flex items-center justify-center transition-colors text-sm"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-brand-900 hover:bg-amberborneo-500 text-white flex items-center justify-center transition-colors text-sm"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>

                <!-- Col 2: Kategori Populer -->
                <div>
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-amberborneo-400 pl-2">Kategori Populer</h3>
                    <ul class="space-y-2.5 text-xs text-zinc-400">
                        <li><a href="{{ route('products.index', ['category' => 'kerupuk-dan-amplang']) }}" class="hover:text-amberborneo-400 transition-colors">Kerupuk & Amplang Ikan</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'olahan-lauk-dan-sambal']) }}" class="hover:text-amberborneo-400 transition-colors">Mandai & Olahan Lauk</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'kue-khas-borneo']) }}" class="hover:text-amberborneo-400 transition-colors">Kue Tradisional Banjar</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'kopi-dan-minuman-herbal']) }}" class="hover:text-amberborneo-400 transition-colors">Kopi Liberika & Herbal</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Pelanggan -->
                <div>
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-amberborneo-400 pl-2">Bantuan & Layanan</h3>
                    <ul class="space-y-2.5 text-xs text-zinc-400">
                        <li><a href="{{ route('orders.tracking') }}" class="hover:text-amberborneo-400 transition-colors">Lacak Status Pesanan</a></li>
                        <li><a href="{{ route('promotions.index') }}" class="hover:text-amberborneo-400 transition-colors">Kupon & Promo Aktif</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-amberborneo-400 transition-colors">Kisah Kami & Kontak Toko</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-amberborneo-400 transition-colors">Masuk Akun / Admin</a></li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Toko -->
                <div>
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-amberborneo-400 pl-2">Hubungi Kami</h3>
                    <div class="space-y-3 text-xs text-zinc-400">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-amberborneo-400 mt-0.5"></i>
                            <span>Jl. Mulawarman No. 45, Samarinda, Kalimantan Timur 75112</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-phone text-amberborneo-400"></i>
                            <span>+62 812-3456-7890</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-amberborneo-400"></i>
                            <span>support@webites.id</span>
                        </div>
                        <div class="pt-2">
                            <span class="inline-block bg-brand-900/90 text-emerald-300 text-[10px] font-semibold px-2.5 py-1 rounded-lg">
                                <i class="fa-regular fa-clock mr-1"></i> Buka Setiap Hari: 08.00 - 21.00 WITA
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Badges -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
                <p>&copy; {{ date('Y') }} <strong>WeBites</strong>. Taste the Best of Borneo. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4 text-zinc-400">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-emerald-400"></i> Transaksi Aman</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-box-open text-amberborneo-400"></i> Kemasan Rapi</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-rotate-left text-blue-400"></i> Jaminan Mutu</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdownMenu');
            dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicked outside
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdownMenu');
            const button = document.getElementById('userMenuDropdown');
            if (dropdown && button && !button.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
