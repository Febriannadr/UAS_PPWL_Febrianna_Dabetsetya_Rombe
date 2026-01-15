<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Halaman semua produk
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Halaman detail produk
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.detail', compact('product'));
    }

    // Halaman kategori (lipstik, serum, dll)
    public function category($category)
    {
        $products = Product::where('category', $category)->get();
        return view('products.index', compact('products'));
    }
}
