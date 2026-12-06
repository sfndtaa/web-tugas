@extends('admin.layouts.app')

@section('page_title', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Ubah Data Produk</h1>
            <p class="text-xs text-slate-500">Edit informasi, harga, foto, atau status produk {{ $product->name }}.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Product Name -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Produk <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Produk <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Origin Region -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Daerah Kalimantan <span class="text-rose-500">*</span></label>
                    <input type="text" name="origin_region" value="{{ old('origin_region', $product->origin_region) }}" required 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Price Normal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Normal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" required min="0" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Discount Price -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Diskon / Promo (Rp) <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="number" name="discount_price" value="{{ old('discount_price', (int)$product->discount_price) }}" min="0" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Stok Tersedia <span class="text-rose-500">*</span></label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Minimum Stock -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Batas Minimum Peringatan Stok <span class="text-rose-500">*</span></label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" required min="0" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Current Image & Replace -->
                <div class="sm:col-span-2 space-y-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Produk Saat Ini & Ganti Foto</label>
                    <div class="flex items-start gap-4">
                        <div id="imagePreviewContainer" class="w-24 h-24 rounded-2xl bg-slate-100 border border-slate-300 flex items-center justify-center overflow-hidden flex-shrink-0">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" id="imageInput" name="image" accept="image/*" onchange="previewProductImage(event)" 
                                   class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-800 file:text-white hover:file:bg-brand-900 cursor-pointer">
                            <span class="text-[10px] text-slate-400 block">Pilih file baru jika ingin mengganti gambar produk.</span>
                            <input type="url" name="image_url" value="{{ old('image_url', str_starts_with($product->image ?? '', 'http') ? $product->image : '') }}" placeholder="Atau perbarui dengan URL gambar eksternal" 
                                   class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-700">
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Lengkap Produk <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="4" required 
                              class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl p-3.5 focus:outline-none focus:ring-2 focus:ring-brand-700">{{ old('description', $product->description) }}</textarea>
                </div>

                <!-- Composition -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Komposisi Bahan</label>
                    <input type="text" name="composition" value="{{ old('composition', $product->composition) }}" 
                           class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-3 focus:outline-none focus:ring-2 focus:ring-brand-700">
                </div>

                <!-- Checkboxes: Featured & Active -->
                <div class="sm:col-span-2 flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded text-brand-800 focus:ring-brand-700">
                        <span class="text-xs font-bold text-slate-700">Tampilkan Sebagai Produk Unggulan</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded text-brand-800 focus:ring-brand-700">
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
                    Perbarui Produk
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
