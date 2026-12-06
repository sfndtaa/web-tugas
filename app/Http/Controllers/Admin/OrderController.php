<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['orderDetails', 'payment']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        // Status counts for badge tabs
        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function show(Order $order)
    {
        $order->load(['orderDetails.product', 'payment', 'promotion', 'customer']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,completed,cancelled',
            'cancel_reason' => 'nullable|required_if:status,cancelled|string|max:500',
        ], [
            'cancel_reason.required_if' => 'Alasan pembatalan pesanan wajib diisi jika pesanan dibatalkan.',
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with('info', 'Status pesanan tidak mengalami perubahan.');
        }

        DB::transaction(function () use ($order, $oldStatus, $newStatus, $validated) {
            // Case 1: Order is being cancelled -> Return stocks
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->orderDetails as $detail) {
                    $product = Product::find($detail->product_id);
                    if ($product) {
                        $prevStock = $product->stock;
                        $product->increment('stock', $detail->quantity);
                        $product->decrement('sold_count', $detail->quantity);
                        $currStock = $product->fresh()->stock;

                        StockHistory::create([
                            'product_id' => $product->id,
                            'type' => 'cancellation',
                            'quantity' => $detail->quantity,
                            'previous_stock' => $prevStock,
                            'current_stock' => $currStock,
                            'reference' => $order->order_code,
                            'notes' => 'Pengembalian stok akibat pembatalan pesanan #' . $order->order_code . ': ' . ($validated['cancel_reason'] ?? 'Tanpa alasan'),
                        ]);
                    }
                }
                $order->cancel_reason = $validated['cancel_reason'] ?? null;
            }

            // Case 2: Order was cancelled and is now being un-cancelled -> Re-deduct stocks
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->orderDetails as $detail) {
                    $product = Product::find($detail->product_id);
                    if ($product) {
                        $prevStock = $product->stock;
                        $product->decrement('stock', $detail->quantity);
                        $product->increment('sold_count', $detail->quantity);
                        $currStock = $product->fresh()->stock;

                        StockHistory::create([
                            'product_id' => $product->id,
                            'type' => 'sale',
                            'quantity' => $detail->quantity,
                            'previous_stock' => $prevStock,
                            'current_stock' => $currStock,
                            'reference' => $order->order_code,
                            'notes' => 'Pengurangan stok kembali setelah status pesanan #' . $order->order_code . ' dipulihkan',
                        ]);
                    }
                }
                $order->cancel_reason = null;
            }

            $order->status = $newStatus;

            // Automatically set payment status to paid if completed
            if ($newStatus === 'completed' && $order->payment_method === 'cod') {
                $order->payment_status = 'paid';
                $order->payment()->updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'payment_method' => 'cod',
                        'amount' => $order->total_amount,
                        'status' => 'verified',
                        'verified_at' => now(),
                        'notes' => 'Pembayaran COD diterima lunas di tempat saat barang sampai.',
                    ]
                );
            }

            $order->save();
        });

        return back()->with('success', 'Status pesanan #' . $order->order_code . ' berhasil diperbarui menjadi "' . $order->status_label . '".');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'payment_notes' => 'nullable|string|max:500',
        ]);

        $order->payment_status = $validated['payment_status'];
        $order->save();

        $payment = Payment::firstOrNew(['order_id' => $order->id]);
        $payment->payment_method = $order->payment_method;
        $payment->amount = $order->total_amount;
        $payment->status = $validated['payment_status'] === 'paid' ? 'verified' : ($validated['payment_status'] === 'refunded' ? 'rejected' : 'pending');
        if ($validated['payment_status'] === 'paid') {
            $payment->verified_at = now();
        }
        if (!empty($validated['payment_notes'])) {
            $payment->notes = $validated['payment_notes'];
        }
        $payment->save();

        return back()->with('success', 'Status pembayaran pesanan #' . $order->order_code . ' berhasil diperbarui!');
    }

    public function invoice(Order $order)
    {
        $order->load(['orderDetails.product', 'payment', 'promotion', 'customer']);
        return view('admin.orders.invoice', compact('order'));
    }
}
