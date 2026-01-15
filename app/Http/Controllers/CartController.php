<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        return view('cart.index', compact('carts'));
    }

    public function add($id)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            $cart->increment('qty');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'qty' => 1
            ]);
        }

        return redirect('/cart');
    }

    public function destroy($id)
{
    $cart = Cart::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

    $cart->delete();

    return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang 🗑️');
}
}
