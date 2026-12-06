<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        $order = null;
        $searched = false;

        if ($request->filled('order_code')) {
            $searched = true;
            $code = trim($request->order_code);
            $phone = trim($request->phone ?? '');

            $query = Order::where('order_code', $code)
                ->with(['orderDetails.product', 'payment', 'promotion']);

            if ($phone) {
                $query->where('customer_phone', 'like', "%{$phone}%");
            }

            $order = $query->first();
        }

        return view('customer.orders.tracking', compact('order', 'searched'));
    }

    public function show(string $order_code)
    {
        $order = Order::where('order_code', $order_code)
            ->with(['orderDetails.product', 'payment', 'promotion'])
            ->firstOrFail();

        // If authenticated as customer and order belongs to another user
        if (Auth::check() && !Auth::user()->isAdmin() && $order->user_id && $order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak untuk melihat pesanan ini.');
        }

        return view('customer.orders.show', compact('order'));
    }

    public function myOrders()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Silakan login untuk melihat riwayat pesanan Anda.');
        }

        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->orWhere('customer_phone', $user->phone)
            ->with(['orderDetails.product', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function uploadProof(Request $request, string $order_code)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'payment_proof.required' => 'File bukti transfer wajib dipilih.',
            'payment_proof.image' => 'File harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar yang diperbolehkan: JPG, JPEG, PNG, WEBP.',
            'payment_proof.max' => 'Ukuran gambar maksimal 3MB.',
        ]);

        $order = Order::where('order_code', $order_code)->firstOrFail();

        $path = $request->file('payment_proof')->store('payments', 'public');

        $payment = Payment::firstOrNew(['order_id' => $order->id]);
        $payment->payment_method = $order->payment_method;
        $payment->amount = $order->total_amount;
        $payment->payment_proof = $path;
        $payment->status = 'pending';
        $payment->notes = 'Bukti pembayaran telah diunggah oleh pelanggan.';
        $payment->save();

        return back()->with('success', 'Bukti transfer berhasil diunggah! Admin WeBites akan segera memverifikasi pembayaran Anda.');
    }
}
