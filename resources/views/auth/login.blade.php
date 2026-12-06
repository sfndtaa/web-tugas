@extends('layouts.app')

@section('title', 'Masuk Akun - WeBites')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-8 shadow-xl space-y-6">
        
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-800 to-brand-950 flex items-center justify-center text-white text-2xl mx-auto shadow-md">
                <i class="fa-solid fa-leaf text-amberborneo-400"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-zinc-900 tracking-tight">Masuk ke WeBites</h1>
            <p class="text-xs text-zinc-500">Gunakan akun Anda untuk mengelola toko atau melihat pesanan.</p>
        </div>

        <!-- Quick Demo Fill Pills for Testing / School Presentation -->
        <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-3.5 space-y-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-amberborneo-800 block">
                <i class="fa-solid fa-key mr-1"></i> Akun Demo Cepat (Siap Uji):
            </span>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <button type="button" onclick="fillAdmin()" 
                        class="p-2 bg-white hover:bg-amber-100 text-zinc-800 font-bold rounded-xl border border-amber-200 text-left transition-colors flex items-center justify-between">
                    <div>
                        <span class="block text-brand-900 font-extrabold text-[11px]">Admin Store</span>
                        <span class="block text-[10px] text-zinc-400 font-mono">admin@webites.id</span>
                    </div>
                    <i class="fa-solid fa-arrow-turn-down text-amberborneo-600 text-xs"></i>
                </button>

                <button type="button" onclick="fillCustomer()" 
                        class="p-2 bg-white hover:bg-amber-100 text-zinc-800 font-bold rounded-xl border border-amber-200 text-left transition-colors flex items-center justify-between">
                    <div>
                        <span class="block text-brand-900 font-extrabold text-[11px]">Customer Demo</span>
                        <span class="block text-[10px] text-zinc-400 font-mono">customer@gmail.com</span>
                    </div>
                    <i class="fa-solid fa-arrow-turn-down text-amberborneo-600 text-xs"></i>
                </button>
            </div>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                           placeholder="••••••••"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-lock absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-brand-800 focus:ring-brand-700">
                    <span class="text-zinc-600">Ingat saya</span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full py-3.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs sm:text-sm rounded-xl shadow-md transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Masuk Sekarang</span>
            </button>
        </form>

        <div class="pt-4 border-t border-zinc-100 text-center text-xs text-zinc-500">
            Belum memiliki akun? 
            <a href="{{ route('register') }}" class="text-brand-800 font-bold hover:underline">
                Daftar sekarang
            </a>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function fillAdmin() {
        document.getElementById('email').value = 'admin@webites.id';
        document.getElementById('password').value = 'admin123';
    }

    function fillCustomer() {
        document.getElementById('email').value = 'customer@gmail.com';
        document.getElementById('password').value = 'customer123';
    }
</script>
@endpush
@endsection
