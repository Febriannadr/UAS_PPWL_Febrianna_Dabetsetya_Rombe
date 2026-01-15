@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-12 bg-pink-50 p-6 rounded-2xl shadow-lg">
    <h2 class="text-2xl font-bold text-pink-600 text-center mb-6">
        Akun Saya 💄
    </h2>

    <div class="space-y-4">
        <div class="bg-white p-3 rounded">
            <p class="text-sm text-gray-500">Nama</p>
            <p class="font-semibold text-pink-700">
                {{ $user->name }}
            </p>
        </div>

        <div class="bg-white p-3 rounded">
            <p class="text-sm text-gray-500">Email</p>
            <p class="font-semibold text-pink-700">
                {{ $user->email }}
            </p>
        </div>

        <div class="bg-white p-3 rounded">
            <p class="text-sm text-gray-500">Tanggal Daftar</p>
            <p class="font-semibold text-pink-700">
                {{ $user->created_at->format('d M Y') }}
            </p>
        </div>
    </div>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button
            class="w-full bg-pink-500 text-white py-2 rounded-lg hover:bg-pink-600">
            Logout 🚪
        </button>
    </form>
</div>
@endsection
