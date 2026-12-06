@extends('admin.layouts.app')

@section('page_title', 'Tambah Produk Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Formulir Tambah Produk Baru</h1>
            <p class="text-xs text-slate-500">Daftarkan varian oleh-oleh khas Kalimantan baru ke dalam katalog WeBites.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Product Name -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Produk <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Amplang Ikan Pipih Belida Mahakam" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Origin Region in Borneo -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Daerah Kalimantan <span class="text-rose-500">*</span></label>
                    <input type="text" name="origin_region" value="{{ old('origin_region') }}" required placeholder="Contoh: Samarinda, Kalimantan Timur" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Price Normal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Normal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="0" placeholder="Contoh: 35000" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Discount Price -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Diskon / Promo (Rp) <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0" placeholder="Kosongkan jika tidak ada promo" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Initial Stock -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Stok Awal <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', 20) }}" required min="0" placeholder="20" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Minimum Stock Alert Limit -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Minimum Peringatan Stok <span class="text-rose-500">*</span></label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" required min="0" placeholder="5" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Image Upload with Instant Preview -->
                <div class="sm:col-span-2 space-y-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Produk</label>
                    <div class="flex items-start gap-4">
                        <div id="imagePreviewContainer" class="w-24 h-24 rounded-2xl bg-slate-100 border border-slate-300 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <i class="fa-regular fa-image text-slate-400 text-2xl"></i>
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewProductImage(event)" 
                                   class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-800 file:text-white hover:file:bg-brand-900 cursor-pointer">
                            <span class="text-[10px] text-slate-400 block">Format: JPG, PNG, WEBP (Maksimal 3MB). Atau masukkan URL foto langsung di bawah jika tidak ada file.</span>
                            <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://images.unsplash.com/... (URL gambar alternatif)" 
                                   class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Lengkap Produk <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Jelaskan cita rasa, keunggulan, tekstur, dan sejarah singkat oleh-oleh..." 
                              class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl p-3.5 focus:outline-none focus:ring-2 focus:ring-brand-700">{{ old('description') }}</textarea>
                </div>

                <!-- Composition -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Komposisi Bahan (Opsional)</label>
                    <input type="text" name="composition" value="{{ old('composition') }}" placeholder="Contoh: Daging ikan belida, tepung tapioka, telur, bawang putih, garam." 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Checkboxes: Featured & Active -->
                <div class="sm:col-span-2 flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded text-brand-800 focus:ring-brand-700">
                        <span class="text-xs font-bold text-slate-700">Tampilkan Sebagai Produk Unggulan</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded text-brand-800 focus:ring-brand-700">
                        <span class="text-xs font-bold text-slate-700">Status Aktif (Bisa Dilihat & Dibeli Pelanggan)</span>
                    </label>
                </div>

            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-bold rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs rounded-xl shadow-sm transition-colors">
                    Simpan Produk
                </button>
            </div>

        </form>
    </div>

</div>

@push('scripts')
<script>
    function previewProductImage(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const container = document.getElementById('imagePreviewContainer');
                container.innerHTML = `<img src="${event.target.result}" class="w-full h-full object-cover">`;
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection
