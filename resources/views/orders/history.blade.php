@extends('layouts.app')

@section('content')

<h2 class="text-3xl font-bold text-pink-700 mb-6">
    📦 Riwayat Pemesanan
</h2>

@if(session('success'))
    <div class="bg-pink-200 p-4 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-md overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="bg-pink-200 text-pink-900">
                <th class="p-3">ID</th>
                <th class="p-3">Total</th>
                <th class="p-3">Status</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
        @foreach($orders as $order)
            <tr class="text-center hover:bg-pink-50">
                <td class="p-3 font-semibold">#{{ $order->id }}</td>
                <td class="p-3">Rp {{ number_format($order->total_price) }}</td>
                <td class="p-3 text-pink-600 font-semibold">
                    {{ $order->status }}
                </td>
                <td class="p-3">
                    {{ $order->created_at->format('d M Y') }}
                </td>
                <td class="p-3">
                    <button
                        onclick="openDetail({{ $order->id }})"
                        class="bg-pink-500 text-white px-4 py-1 rounded-lg text-sm hover:bg-pink-600">
                        Detail
                    </button>
                </td>
            </tr>

            <!-- MODAL DETAIL -->
            <div
                id="detail-{{ $order->id }}"
                class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">

                <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 relative">
                    <button
                        onclick="closeDetail({{ $order->id }})"
                        class="absolute top-3 right-4 text-gray-400 hover:text-red-500 text-xl">
                        ✕
                    </button>

                    <h3 class="text-xl font-bold text-pink-700 mb-4">
                        🧾 Detail Pesanan #{{ $order->id }}
                    </h3>

                    <div class="space-y-2 text-sm text-gray-700">
                        <p><strong>Nama:</strong> {{ $order->name }}</p>
                        <p><strong>Email:</strong> {{ $order->email }}</p>
                        <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>
                        <p><strong>Catatan:</strong> {{ $order->note ?? '-' }}</p>
                        <p><strong>Total:</strong> Rp {{ number_format($order->total_price) }}</p>
                        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div class="mt-6 text-right">
                        <button
                            onclick="closeDetail({{ $order->id }})"
                            class="bg-pink-500 text-white px-5 py-2 rounded-lg hover:bg-pink-600">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
        </tbody>
    </table>
</div>

<script>
    function openDetail(id) {
        document.getElementById('detail-' + id).classList.remove('hidden');
    }

    function closeDetail(id) {
        document.getElementById('detail-' + id).classList.add('hidden');
    }
</script>

@endsection
