<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'out') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock_status === 'low') {
                $query->whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0);
            } elseif ($request->stock_status === 'safe') {
                $query->whereColumn('stock', '>', 'min_stock');
            }
        }

        $products = $query->orderBy('stock', 'asc')->paginate(12)->withQueryString();

        $totalStock = Product::sum('stock');
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')->where('stock', '>', 0)->count();

        return view('admin.inventory.index', compact('products', 'totalStock', 'outOfStockCount', 'lowStockCount'));
    }

    public function adjustStock(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ], [
            'product_id.required' => 'Pilih produk yang ingin disesuaikan stoknya.',
            'quantity.required' => 'Jumlah stok wajib diisi.',
            'quantity.min' => 'Jumlah stok minimal 1.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        DB::transaction(function () use ($product, $validated) {
            $prevStock = $product->stock;
            $qty = (int) $validated['quantity'];

            if ($validated['type'] === 'in') {
                $newStock = $prevStock + $qty;
                $reference = 'RESTOCK-MANUAL';
            } elseif ($validated['type'] === 'out') {
                if ($prevStock < $qty) {
                    throw new \Exception('Stok saat ini (' . $prevStock . ') tidak mencukupi untuk dikeluarkan sebesar ' . $qty . '.');
                }
                $newStock = $prevStock - $qty;
                $reference = 'OUT-MANUAL';
            } else { // adjustment to target quantity
                $newStock = $qty;
                $reference = 'AUDIT-OPNAME';
            }

            $product->stock = $newStock;
            $product->save();

            StockHistory::create([
                'product_id' => $product->id,
                'type' => $validated['type'],
                'quantity' => $validated['type'] === 'adjustment' ? abs($newStock - $prevStock) : $qty,
                'previous_stock' => $prevStock,
                'current_stock' => $newStock,
                'reference' => $reference,
                'notes' => $validated['notes'] ?? 'Penyesuaian stok oleh admin',
            ]);
        });

        return back()->with('success', 'Stok produk "' . $product->name . '" berhasil diperbarui!');
    }

    public function history(Request $request)
    {
        $query = StockHistory::with('product');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $histories = $query->latest()->paginate(15)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('admin.inventory.history', compact('histories', 'products'));
    }
}
