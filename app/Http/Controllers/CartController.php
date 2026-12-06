<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $coupon = session()->get('coupon', null);

        $subtotal = 0;
        foreach ($cart as $id => $item) {
            // Re-verify current price and stock from database
            $product = Product::find($id);
            if ($product && $product->is_active) {
                $cart[$id]['price'] = $product->final_price;
                $cart[$id]['stock'] = $product->stock;
                // If stock is less than cart quantity, adjust down
                if ($cart[$id]['quantity'] > $product->stock) {
                    $cart[$id]['quantity'] = max(1, $product->stock);
                }
                $subtotal += $cart[$id]['price'] * $cart[$id]['quantity'];
            } else {
                unset($cart[$id]);
            }
        }
        session()->put('cart', $cart);

        // Recalculate coupon if any
        $discountAmount = 0;
        if ($coupon) {
            $promo = Promotion::where('code', $coupon['code'])->first();
            if ($promo && $promo->isValidFor($subtotal)) {
                $discountAmount = $promo->calculateDiscount($subtotal);
                $coupon['discount_amount'] = $discountAmount;
                session()->put('coupon', $coupon);
            } else {
                session()->forget('coupon');
                $coupon = null;
            }
        }

        $total = max(0, $subtotal - $discountAmount);

        return view('customer.cart', compact('cart', 'subtotal', 'discountAmount', 'total', 'coupon'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::active()->findOrFail($request->product_id);
        $qtyToAdd = (int) $request->input('quantity', 1);

        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, stok produk ' . $product->name . ' sedang habis.');
        }

        $cart = session()->get('cart', []);
        $currentQty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;
        $newQty = $currentQty + $qtyToAdd;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia (sisa stok: ' . $product->stock . ').');
        }

        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->final_price,
            'original_price' => $product->price,
            'image' => $product->image_url,
            'quantity' => $newQty,
            'stock' => $product->stock,
            'origin_region' => $product->origin_region,
        ];

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => count($cart),
            ]);
        }

        return back()->with('success', $product->name . ' berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::active()->findOrFail($request->product_id);
        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $newQty = (int) $request->quantity;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (sisa stok: ' . $product->stock . ').');
        }

        $cart[$product->id]['quantity'] = $newQty;
        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;

        if (isset($cart[$productId])) {
            $name = $cart[$productId]['name'];
            unset($cart[$productId]);
            session()->put('cart', $cart);
            return back()->with('success', $name . ' dihapus dari keranjang.');
        }

        return back();
    }

    public function clear()
    {
        session()->forget('cart');
        session()->forget('coupon');
        return redirect()->route('cart.index')->with('success', 'Keranjang belanja telah dikosongkan.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $code = strtoupper(trim($request->coupon_code));
        $promo = Promotion::where('code', $code)->first();

        if (!$promo) {
            return back()->with('error', 'Kode voucher "' . $code . '" tidak ditemukan.');
        }

        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        if (!$promo->isValidFor($subtotal)) {
            if (!$promo->is_active) {
                return back()->with('error', 'Voucher ini sudah tidak aktif.');
            }
            if ($promo->start_date && now()->lt($promo->start_date)) {
                return back()->with('error', 'Voucher ini belum mulai berlaku.');
            }
            if ($promo->end_date && now()->gt($promo->end_date)) {
                return back()->with('error', 'Voucher ini telah kedaluwarsa.');
            }
            if ($subtotal < (float) $promo->min_spend) {
                return back()->with('error', 'Voucher ini memerlukan minimal belanja Rp ' . number_format($promo->min_spend, 0, ',', '.') . '.');
            }
            return back()->with('error', 'Voucher tidak memenuhi syarat untuk keranjang saat ini.');
        }

        $discount = $promo->calculateDiscount($subtotal);

        session()->put('coupon', [
            'id' => $promo->id,
            'code' => $promo->code,
            'title' => $promo->title,
            'discount_amount' => $discount,
        ]);

        return back()->with('success', 'Voucher ' . $promo->code . ' berhasil digunakan! Anda hemat Rp ' . number_format($discount, 0, ',', '.'));
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Voucher telah dihapus.');
    }
}
