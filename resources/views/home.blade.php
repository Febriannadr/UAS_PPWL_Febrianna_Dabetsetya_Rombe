@extends('layouts.app')

@section('content')

<!-- ================= SLIDER / HERO ================= -->
<div x-data="{ slide: 1 }" class="relative mb-14">

    <!-- Slide 1 -->
    <div x-show="slide === 1"
        class="bg-gradient-to-r from-pink-300 to-pink-400 rounded-3xl p-10 grid md:grid-cols-2 items-center gap-6">
        <div class="text-white">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                Your Beauty ✨
            </h1>
            <p class="text-lg mb-6">
                Temukan skincare & kosmetik terbaik untuk glow up setiap hari 💕
            </p>
            <a href="{{ route('products') }}"
                class="bg-white text-pink-600 font-semibold px-6 py-3 rounded-full shadow">
                Belanja Sekarang
            </a>
        </div>
        <img src="/images/banner1.png" class="hidden md:block w-full max-w-md mx-auto">
    </div>

    <!-- Slide 2 -->
    <div x-show="slide === 2"
        class="bg-gradient-to-r from-pink-200 to-pink-300 rounded-3xl p-10 grid md:grid-cols-2 items-center gap-6">
        <div class="text-white">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                Diskon 50% 🎉
            </h1>
            <p class="text-lg mb-6">
                Produk skincare terbaru & best seller
            </p>
            <a href="{{ route('products') }}"
                class="bg-white text-pink-600 font-semibold px-6 py-3 rounded-full shadow">
                Lihat Promo
            </a>
        </div>
        <img src="/images/logo.jpeg" class="hidden md:block w-full max-w-md mx-auto">
    </div>

    <!-- Control -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
        <button @click="slide = 1" class="w-3 h-3 rounded-full bg-white"></button>
        <button @click="slide = 2" class="w-3 h-3 rounded-full bg-white/50"></button>
    </div>
</div>

<!-- ================= KATEGORI ================= -->
<h3 class="text-3xl font-bold text-pink-700 mb-6 text-center">
    Kategori 💖
</h3>

<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
    @php
        $categories = ['Foundation','Lipstik','Sunscreen','Serum'];
    @endphp

    @foreach($categories as $cat)
    <a href="/category/{{ strtolower($cat) }}"
       class="bg-pink-100 rounded-2xl p-6 text-center hover:bg-pink-200 transition">
        <p class="text-xl font-semibold text-pink-700">{{ $cat }}</p>
    </a>
    @endforeach
</div>

<!-- ================= PROMO STRIP ================= -->
<div class="bg-pink-100 border border-pink-200 rounded-2xl p-6 mb-16 flex flex-col md:flex-row items-center justify-between">
    <div>
        <h2 class="text-3xl font-bold text-pink-700">
            Free Ongkir 💌
        </h2>
        <p class="text-pink-600">
            Minimal belanja tertentu
        </p>
    </div>
    <a href="{{ route('products') }}"
       class="mt-4 md:mt-0 bg-pink-500 text-white px-6 py-3 rounded-full">
        Belanja Sekarang
    </a>
</div>

<!-- ================= PRODUK ================= -->
<h3 class="text-3xl font-bold text-pink-700 mb-8 text-center">
    Produk Unggulan 💕
</h3>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
@foreach($products as $product)
    <div class="bg-white rounded-2xl shadow-lg p-4 hover:-translate-y-2 transition relative">

        <!-- Badge -->
        <span class="absolute top-3 left-3 bg-pink-500 text-white text-xs px-2 py-1 rounded-full">
            Best Seller
        </span>

        <img src="/images/{{ $product->image }}"
            class="rounded-xl mb-4 h-44 w-full object-cover">

        <h4 class="font-semibold text-pink-800 text-lg">
            {{ $product->name }}
        </h4>

        <p class="text-pink-500 font-bold mt-1">
            Rp {{ number_format($product->price) }}
        </p>

        <a href="/products/{{ $product->id }}"
           class="block mt-4 bg-pink-400 text-white text-center py-2 rounded-xl hover:bg-pink-500">
            Lihat Detail
        </a>
    </div>
@endforeach
</div>

@endsection
