@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <h2 class="text-3xl font-bold text-pink-700 mb-6 text-center">
        🛒 Keranjang Belanja
    </h2>

    @if($carts->count() == 0)
        <div class="bg-white rounded-xl shadow p-6 text-center text-gray-500">
            Keranjang masih kosong 💔
        </div>
    @else

    <!-- TABLE CART (TANPA FORM CHECKOUT) -->
    <div class="bg-white rounded-xl shadow-md overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-pink-200 text-pink-900">
                    <th class="p-4 text-left">Produk</th>
                    <th class="p-4 text-center">Harga</th>
                    <th class="p-4 text-center">Qty</th>
                    <th class="p-4 text-right">Subtotal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @php $total = 0; @endphp

                @foreach($carts as $cart)
                    @php
                        $subtotal = $cart->product->price * $cart->qty;
                        $total += $subtotal;
                    @endphp

                    <tr class="hover:bg-pink-50 transition">
                        <td class="p-4 font-medium">
                            {{ $cart->product->name }}
                        </td>
                        <td class="p-4 text-center">
                            Rp {{ number_format($cart->product->price) }}
                        </td>
                        <td class="p-4 text-center">
                            {{ $cart->qty }}
                        </td>
                        <td class="p-4 text-right font-semibold">
                            Rp {{ number_format($subtotal) }}
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-500 hover:text-red-700 font-semibold">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr class="bg-pink-100 font-bold">
                    <td colspan="3" class="p-4 text-right">Total</td>
                    <td class="p-4 text-right text-pink-700">
                        Rp {{ number_format($total) }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- FORM CHECKOUT (SENDIRI, TIDAK MEMBUNGKUS TABLE) -->
    <form action="{{ route('checkout') }}" method="POST">
        @csrf

        <!-- FORM DATA PEMBELI -->
        <div class="bg-white rounded-xl shadow-md p-6 mt-8">
            <h3 class="text-xl font-semibold text-pink-700 mb-4">
                🧾 Data Pembeli
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" name="name" required
                        class="w-full rounded-lg border-gray-300 focus:border-pink-400 focus:ring-pink-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Email
                    </label>
                    <input type="email" name="email" required
                        class="w-full rounded-lg border-gray-300 focus:border-pink-400 focus:ring-pink-400">
                </div>

                <div>
    <label class="block text-sm font-medium text-gray-600 mb-1">
        Metode Pembayaran
    </label>

    <select name="payment_method" id="payment_method" required
        onchange="showPaymentOption(this.value)"
        class="w-full rounded-lg border-gray-300 focus:border-pink-400 focus:ring-pink-400">
        <option value="">-- Pilih Metode --</option>
        <option value="transfer">Transfer Bank</option>
        <option value="ewallet">E-Wallet</option>
        <option value="cod">COD</option>
    </select>

    <!-- PILIH BANK -->
    <div id="bank_option" class="hidden mt-3">
        <label class="block text-sm font-medium text-gray-600 mb-1">
            Pilih Bank
        </label>
        <select name="bank_name"
            onchange="showBankInfo(this.value)"
            class="w-full rounded-lg border-gray-300 focus:border-pink-400 focus:ring-pink-400">
            <option value="">-- Pilih Bank --</option>
            <option value="bca">BCA</option>
            <option value="bri">BRI</option>
            <option value="bni">BNI</option>
        </select>
    </div>

    <!-- INFO BANK -->
    <div id="bank_info" class="hidden mt-2 text-sm text-gray-700 bg-pink-50 p-3 rounded-lg"></div>

    <!-- PILIH E-WALLET -->
    <div id="ewallet_option" class="hidden mt-3">
        <label class="block text-sm font-medium text-gray-600 mb-1">
            Pilih E-Wallet
        </label>
        <select name="ewallet_name"
            onchange="showEwalletInfo(this.value)"
            class="w-full rounded-lg border-gray-300 focus:border-pink-400 focus:ring-pink-400">
            <option value="">-- Pilih E-Wallet --</option>
            <option value="shopeepay">ShopeePay</option>
            <option value="dana">Dana</option>
            <option value="gopay">GoPay</option>
        </select>
    </div>

    <!-- INFO E-WALLET -->
    <div id="ewallet_info" class="hidden mt-2 text-sm text-gray-700 bg-pink-50 p-3 rounded-lg"></div>
</div>


                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Catatan Tambahan
                    </label>
                    <textarea name="note" rows="3"
                        class="w-full rounded-lg border-gray-300 focus:border-pink-400 focus:ring-pink-400"></textarea>
                </div>

            </div>
        </div>

        <!-- BUTTON -->
        <div class="flex justify-end mt-6">
            <button type="submit"
                class="bg-pink-500 text-white px-8 py-3 rounded-xl font-semibold hover:bg-pink-600 transition shadow-md">
                Checkout 💖
            </button>
        </div>
    </form>

    @endif
</div>
<script>
function showPaymentOption(method) {
    document.getElementById('bank_option').classList.add('hidden');
    document.getElementById('ewallet_option').classList.add('hidden');
    document.getElementById('bank_info').classList.add('hidden');
    document.getElementById('ewallet_info').classList.add('hidden');

    if (method === 'transfer') {
        document.getElementById('bank_option').classList.remove('hidden');
    } else if (method === 'ewallet') {
        document.getElementById('ewallet_option').classList.remove('hidden');
    }
}

function showBankInfo(bank) {
    let info = '';
    if (bank === 'bca') {
        info = '🏦 BCA<br>No Rekening: <b>1234567890</b><br>a.n. Anna Store';
    } else if (bank === 'bri') {
        info = '🏦 BRI<br>No Rekening: <b>0987654321</b><br>a.n. Anna Store';
    } else if (bank === 'bni') {
        info = '🏦 BNI<br>No Rekening: <b>1122334455</b><br>a.n. Anna Store';
    }

    if (info !== '') {
        document.getElementById('bank_info').innerHTML = info;
        document.getElementById('bank_info').classList.remove('hidden');
    }
}

function showEwalletInfo(wallet) {
    let info = '';
    if (wallet === 'shopeepay') {
        info = '📱 ShopeePay<br>No HP: <b>0812-3456-7890</b>';
    } else if (wallet === 'dana') {
        info = '📱 Dana<br>No HP: <b>0813-9876-5432</b>';
    } else if (wallet === 'gopay') {
        info = '📱 GoPay<br>No HP: <b>0811-2233-4455</b>';
    }

    if (info !== '') {
        document.getElementById('ewallet_info').innerHTML = info;
        document.getElementById('ewallet_info').classList.remove('hidden');
    }
}
</script>

@endsection
