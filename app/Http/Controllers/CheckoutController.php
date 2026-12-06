<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        // Recalculate subtotal from database
        $subtotal = 0;
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product || !$product->is_active || $product->stock <= 0) {
                unset($cart[$id]);
                continue;
            }
            $subtotal += $product->final_price * $item['quantity'];
        }

        if (empty($cart)) {
            session()->forget('cart');
            return redirect()->route('cart.index')->with('error', 'Produk di keranjang Anda sudah tidak tersedia.');
        }

        session()->put('cart', $cart);

        // Coupon calculation
        $coupon = session()->get('coupon', null);
        $discountAmount = 0;
        if ($coupon) {
            $promo = Promotion::where('code', $coupon['code'])->first();
            if ($promo && $promo->isValidFor($subtotal)) {
                $discountAmount = $promo->calculateDiscount($subtotal);
            } else {
                session()->forget('coupon');
                $coupon = null;
            }
        }

        $total = max(0, $subtotal - $discountAmount);
        $user = Auth::user();

        return view('customer.checkout', compact('cart', 'subtotal', 'discountAmount', 'total', 'coupon', 'user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'shipping_address' => 'required|string|max:1000',
            'shipping_method' => 'required|string',
            'payment_method' => 'required|in:transfer_bank,cod',
            'bank_name' => 'nullable|required_if:payment_method,transfer_bank|string',
            'notes' => 'nullable|string|max:500',
        ], [
            'customer_name.required' => 'Nama penerima pesanan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman lengkap wajib diisi.',
            'shipping_method.required' => 'Metode pengiriman wajib dipilih.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'bank_name.required_if' => 'Silakan pilih rekening bank tujuan transfer.',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        // Run entire order creation inside Database Transaction
        try {
            $order = DB::transaction(function () use ($validated, $cart) {
                // 1. Verify stocks and calculate verified subtotal
                $subtotal = 0;
                $productsToUpdate = [];

                foreach ($cart as $productId => $item) {
                    // Lock product row for update to prevent race conditions
                    $product = Product::where('id', $productId)->lockForUpdate()->first();

                    if (!$product || !$product->is_active) {
                        throw new \Exception('Produk "' . ($item['name'] ?? 'terpilih') . '" saat ini tidak lagi tersedia.');
                    }

                    if ($product->stock < $item['quantity']) {
                        throw new \Exception('Stok untuk "' . $product->name . '" tidak mencukupi (sisa: ' . $product->stock . ', diminta: ' . $item['quantity'] . ').');
                    }

                    $unitPrice = $product->final_price;
                    $lineTotal = $unitPrice * $item['quantity'];
                    $subtotal += $lineTotal;

                    $productsToUpdate[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                }

                // 2. Validate Promotion if any
                $coupon = session()->get('coupon', null);
                $discountAmount = 0;
                $promotionId = null;

                if ($coupon) {
                    $promo = Promotion::where('code', $coupon['code'])->lockForUpdate()->first();
                    if ($promo && $promo->isValidFor($subtotal)) {
                        $discountAmount = $promo->calculateDiscount($subtotal);
                        $promotionId = $promo->id;
                        $promo->increment('usage_count');
                    }
                }

                $totalAmount = max(0, $subtotal - $discountAmount);

                // 3. Find or Create Customer
                $userId = Auth::id();
                $customer = Customer::firstOrCreate(
                    ['phone' => $validated['customer_phone']],
                    [
                        'user_id' => $userId,
                        'name' => $validated['customer_name'],
                        'email' => $validated['customer_email'] ?? null,
                        'address' => $validated['shipping_address'],
                    ]
                );

                $customer->increment('total_orders');
                $customer->increment('total_spent', $totalAmount);

                // 4. Generate Unique Order Code
                $todayPrefix = 'WB-' . date('Ymd') . '-';
                $todayCount = Order::whereDate('created_at', today())->count() + 1;
                $orderCode = $todayPrefix . str_pad((string)$todayCount, 4, '0', STR_PAD_LEFT);

                // Ensure unique code
                while (Order::where('order_code', $orderCode)->exists()) {
                    $orderCode = $todayPrefix . strtoupper(Str::random(4));
                }

                // 5. Create Order
                $order = Order::create([
                    'order_code' => $orderCode,
                    'customer_id' => $customer->id,
                    'user_id' => $userId,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_email' => $validated['customer_email'] ?? null,
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_method' => $validated['shipping_method'],
                    'payment_method' => $validated['payment_method'],
                    'bank_name' => $validated['bank_name'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'promotion_id' => $promotionId,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                ]);

                // 6. Save Order Details, Deduct Stock, and Record Stock History
                foreach ($productsToUpdate as $pData) {
                    $product = $pData['product'];
                    $qty = $pData['quantity'];
                    $price = $pData['unit_price'];
                    $lineTotal = $pData['line_total'];

                    // Save snapshot of product name and price
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $price,
                        'quantity' => $qty,
                        'subtotal' => $lineTotal,
                    ]);

                    // Deduct stock safely
                    $previousStock = $product->stock;
                    $product->decrement('stock', $qty);
                    $product->increment('sold_count', $qty);
                    $currentStock = $product->fresh()->stock;

                    // Log stock history
                    StockHistory::create([
                        'product_id' => $product->id,
                        'type' => 'sale',
                        'quantity' => $qty,
                        'previous_stock' => $previousStock,
                        'current_stock' => $currentStock,
                        'reference' => $order->order_code,
                        'notes' => 'Pesanan baru #' . $order->order_code . ' oleh ' . $validated['customer_name'],
                    ]);
                }

                // 7. Record Promotion Usage if applied
                if ($promotionId && $discountAmount > 0) {
                    PromotionUsage::create([
                        'promotion_id' => $promotionId,
                        'order_id' => $order->id,
                        'customer_phone' => $validated['customer_phone'],
                        'discount_amount' => $discountAmount,
                    ]);
                }

                // 8. Create Payment Record
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $order->payment_method,
                    'amount' => $order->total_amount,
                    'status' => 'pending',
                    'notes' => $order->payment_method === 'cod'
                        ? 'Pembayaran di tempat saat barang diterima.'
                        : 'Menunggu transfer pembayaran ke rekening ' . ($order->bank_name ?? 'Bank Toko'),
                ]);

                return $order;
            });

            // Clear cart & coupon
            session()->forget('cart');
            session()->forget('coupon');

            return redirect()->route('checkout.success', $order->order_code)
                ->with('success', 'Pesanan Anda berhasil dibuat dengan kode #' . $order->order_code . '!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage())->withInput();
        }
    }

    public function success(string $order_code)
    {
        $order = Order::where('order_code', $order_code)
            ->with(['orderDetails.product', 'payment', 'promotion'])
            ->firstOrFail();

        return view('customer.checkout_success', compact('order'));
    }
}
