@extends('admin.layouts.app')

@section('page_title', 'Buat Voucher Promo Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Formulir Voucher Baru</h1>
        <a href="{{ route('admin.promotions.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.promotions.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Kupon Voucher <span class="text-rose-500">*</span></label>
                <input type="text" name="code" value="{{ old('code') }}" required placeholder="Contoh: BORNEOHEMAT" 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 uppercase font-mono tracking-wider focus:outline-none focus:ring-2 focus:ring-brand-700">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Promo <span class="text-rose-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Diskon Sambutan Borneo 10%" 
                       class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Diskon <span class="text-rose-500">*</span></label>
                    <select name="discount_type" required class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                        <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                        <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nilai Diskon <span class="text-rose-500">*</span></label>
                    <input type="number" name="discount_value" value="{{ old('discount_value') }}" required min="1" placeholder="Contoh: 10 atau 15000" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Minimal Pembelian (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="min_spend" value="{{ old('min_spend', 50000) }}" required min="0" placeholder="50000" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Maksimal Diskon (Rp) <span class="text-slate-400 font-normal">(Untuk %)</span></label>
                    <input type="number" name="max_discount" value="{{ old('max_discount') }}" min="0" placeholder="Contoh: 20000" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai Berlaku</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berakhir</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Syarat Ketentuan</label>
                <textarea name="description" rows="2" placeholder="Ketentuan khusus voucher..." 
                          class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-brand-700">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded text-brand-800 focus:ring-brand-700">
                    <span class="text-xs font-bold text-slate-700">Aktifkan Voucher Ini Sekarang</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.promotions.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm">
                    Simpan Voucher
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
