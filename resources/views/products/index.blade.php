@extends('layouts.app')

@section('content')

<h2 class="text-3xl font-bold text-pink-700 mb-6">All Produk</h2>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
@foreach($products as $product)
    <div class="bg-white rounded-xl shadow-md p-4 hover:scale-105 transition">
        <img src="/images/{{ $product->image }}" class="rounded-lg mb-3" alt="">
        <h4 class="font-semibold text-pink-800">{{ $product->name }}</h4>
        <p class="text-pink-600 font-bold">Rp {{ number_format($product->price) }}</p>

        <a href="/products/{{ $product->id }}"
           class="block mt-3 bg-pink-400 text-white text-center py-2 rounded-lg hover:bg-pink-500">
            Detail Produk
        </a>
    </div>
@endforeach
</div>

@endsection
