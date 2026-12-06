<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('origin_region', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            } elseif ($request->stock_status === 'out') {
                $query->where('stock', '<=', 0);
            }
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'origin_region' => 'required|string|max:255',
            'description' => 'required|string',
            'composition' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url|max:500',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.min' => 'Harga produk tidak boleh bernilai negatif.',
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga normal.',
            'stock.required' => 'Jumlah stok awal wajib diisi.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
            'min_stock.required' => 'Batas minimum stok wajib diisi.',
            'origin_region.required' => 'Asal daerah Kalimantan wajib diisi.',
            'description.required' => 'Deskripsi lengkap produk wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 3MB.',
        ]);

        // Generate unique slug
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $validated['slug'] = $slug;

        // Image handling: either uploaded file or external image URL
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->input('image_url');
        } else {
            $validated['image'] = null;
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        $product = Product::create($validated);

        // Record Initial Stock
        if ($product->stock > 0) {
            StockHistory::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $product->stock,
                'previous_stock' => 0,
                'current_stock' => $product->stock,
                'reference' => 'INITIAL-STOCK',
                'notes' => 'Pencatatan stok awal saat produk baru didaftarkan.',
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'origin_region' => 'required|string|max:255',
            'description' => 'required|string',
            'composition' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url|max:500',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.min' => 'Harga produk tidak boleh bernilai negatif.',
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga normal.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
            'min_stock.required' => 'Batas minimum stok wajib diisi.',
            'origin_region.required' => 'Asal daerah Kalimantan wajib diisi.',
            'description.required' => 'Deskripsi lengkap produk wajib diisi.',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->input('image_url');
        }

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        // Check if stock changed manually
        $previousStock = $product->stock;
        $newStock = (int) $validated['stock'];

        if ($previousStock !== $newStock) {
            StockHistory::create([
                'product_id' => $product->id,
                'type' => 'adjustment',
                'quantity' => abs($newStock - $previousStock),
                'previous_stock' => $previousStock,
                'current_stock' => $newStock,
                'reference' => 'ADMIN-ADJUST',
                'notes' => 'Penyesuaian manual stok dari ' . $previousStock . ' menjadi ' . $newStock,
            ]);
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $product->name . '" berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // If product has transaction history, deactivate instead of raw hard delete to maintain foreign key integrity
        if ($product->orderDetails()->exists()) {
            $product->update(['is_active' => false]);
            return back()->with('info', 'Produk memiliki riwayat transaksi, status produk otomatis diubah menjadi Non-Aktif demi menjaga integritas data laporan.');
        }

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus secara permanen.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        $statusStr = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', 'Status produk "' . $product->name . '" berhasil ' . $statusStr . '.');
    }
}
