@extends('layouts.app')

@section('title', 'Daftar Akun Baru - WeBites')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-8 shadow-xl space-y-6">
        
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-800 to-brand-950 flex items-center justify-center text-white text-2xl mx-auto shadow-md">
                <i class="fa-solid fa-user-plus text-amberborneo-400"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-zinc-900 tracking-tight">Daftar Akun Pelanggan</h1>
            <p class="text-xs text-zinc-500">Buat akun untuk kemudahan pemesanan dan pelacakan oleh-oleh.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Contoh: Budi Pratama"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-user absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                           placeholder="081234567890"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-phone absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Alamat Lengkap (Opsional)</label>
                <textarea name="address" rows="2"
                          placeholder="Kota / Kabupaten, alamat pengiriman Anda..."
                          class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Password <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="password" name="password" required
                           placeholder="Minimal 6 karakter"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-lock absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Konfirmasi Password <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <input type="password" name="password_confirmation" required
                           placeholder="Ulangi password"
                           class="w-full bg-zinc-50 border border-zinc-200 text-zinc-800 text-xs rounded-xl pl-10 pr-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all">
                    <i class="fa-solid fa-lock-open absolute left-3.5 top-3.5 text-zinc-400 text-sm"></i>
                </div>
            </div>

            <button type="submit" 
                    class="w-full py-3.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs sm:text-sm rounded-xl shadow-md transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                <i class="fa-solid fa-user-check"></i>
                <span>Daftar Akun</span>
            </button>
        </form>

        <div class="pt-4 border-t border-zinc-100 text-center text-xs text-zinc-500">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="text-brand-800 font-bold hover:underline">
                Masuk di sini
            </a>
        </div>

    </div>
</div>
@endsection
