<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        // VALIDASI INPUT
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'payment_method' => 'required|string',
            'note' => 'nullable|string',
        ]);

        // AMBIL CART USER
        $carts = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($carts->count() == 0) {
            return redirect('/cart')->with('error', 'Keranjang kosong');
        }

        // HITUNG TOTAL
        $total = 0;
        foreach ($carts as $cart) {
            $total += $cart->product->price * $cart->qty;
        }

        // SIMPAN ORDER
        Order::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'payment_method' => $request->payment_method,
            'note' => $request->note,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        // HAPUS CART
        Cart::where('user_id', Auth::id())->delete();

        return redirect('/orders')->with('success', 'Pesanan berhasil dibuat 💕');
    }

    public function history()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }
}
