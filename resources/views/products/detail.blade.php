@extends('layouts.app')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 gap-10">
    <img src="/images/{{ $product->image }}" class="rounded-xl shadow-md" alt="">

    <div>
        <h2 class="text-3xl font-bold text-pink-700 mb-4">{{ $product->name }}</h2>

        <p class="text-xl font-semibold text-pink-600 mb-4">
            Rp {{ number_format($product->price) }}
        </p>

        <p class="text-gray-600 mb-6">
            {{ $product->description }}
        </p>

        <form action="/cart/add/{{ $product->id }}" method="POST">
            @csrf
            <button class="bg-pink-400 text-white px-6 py-3 rounded-xl hover:bg-pink-500">
                🛒 Tambah ke Keranjang
            </button>
        </form>
    </div>
</div>

@endsection
