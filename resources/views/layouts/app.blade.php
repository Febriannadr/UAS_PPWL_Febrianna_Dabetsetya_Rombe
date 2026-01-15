<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Your Beauty</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pink-50">
<script src="//unpkg.com/alpinejs" defer></script>

<!-- NAVBAR -->
<nav class="bg-pink-200 shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

     <!-- LEFT MENU -->
<div class="flex items-center gap-6 font-semibold text-pink-800">

    <!-- LOGO -->
    <a href="/" class="flex items-center gap-2">
        <img 
            src="{{ asset('images/logo.jpeg') }}" 
            alt="Your Beauty Logo"
            class="w-8 h-8 rounded-full object-cover"
        >
    </a>

    <a href="/" class="hover:text-pink-600">Home</a>

    <a href="/products" class="hover:text-pink-600">All Produk</a>

    <!-- KOSMETIK -->
    <div class="relative group">
        <button class="flex items-center gap-1 text-pink-700 hover:text-pink-500 font-medium">
            Kosmetik <span class="text-xs">▾</span>
        </button>

        <div
            class="absolute top-full left-0 mt-2 w-44 bg-white rounded-xl shadow-lg border border-pink-100 
                   opacity-0 invisible group-hover:opacity-100 group-hover:visible 
                   transition-all duration-200 z-50">

            <a href="/category/foundation" class="block px-4 py-2 hover:bg-pink-50">Foundation</a>
            <a href="/category/lipstik" class="block px-4 py-2 hover:bg-pink-50">Lipstik</a>
            <a href="/category/blushon" class="block px-4 py-2 hover:bg-pink-50">Blushon</a>
            <a href="/category/eyeshadow" class="block px-4 py-2 hover:bg-pink-50">Eyeshadow</a>
        </div>
    </div>

    <!-- SKINCARE -->
    <div class="relative group">
        <button class="flex items-center gap-1 text-pink-700 hover:text-pink-500 font-medium">
            Skincare <span class="text-xs">▾</span>
        </button>

        <div
            class="absolute top-full left-0 mt-2 w-44 bg-white rounded-xl shadow-lg border border-pink-100 
                   opacity-0 invisible group-hover:opacity-100 group-hover:visible 
                   transition-all duration-200 z-50">

            <a href="/category/toner" class="block px-4 py-2 hover:bg-pink-50">Toner</a>
            <a href="/category/moisturizer" class="block px-4 py-2 hover:bg-pink-50">Moisturizer</a>
            <a href="/category/serum" class="block px-4 py-2 hover:bg-pink-50">Serum</a>
            <a href="/category/sunscreen" class="block px-4 py-2 hover:bg-pink-50">Sunscreen</a>
        </div>
    </div>

</div>


        <!-- CENTER TITLE -->
        <h1 class="text-2xl font-bold text-pink-700">Your Beauty</h1>

       <!-- RIGHT ICON -->
<div class="relative flex items-center gap-4 text-xl text-pink-700">

    <a href="/orders">🗒️</a>
    <a href="/cart">🛒</a>

    @auth
        <!-- PROFILE DROPDOWN -->
        <div class="relative">
            <!-- ICON -->
            <button id="profileBtn" class="focus:outline-none">
                👤
            </button>

            <!-- DROPDOWN -->
            <div id="profileMenu"
                 class="hidden absolute right-0 mt-3 w-40 bg-white rounded-xl shadow-lg border border-pink-100 text-sm z-50">

                <a href="/profile"
                   class="block px-4 py-2 text-gray-700 hover:bg-pink-50 rounded-t-xl">
                    👤 Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 text-red-500 hover:bg-pink-50 rounded-b-xl">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </div>
    @else
        <a href="/login">👤</a>
    @endauth

</div>
<script>
    const btn = document.getElementById('profileBtn');
    const menu = document.getElementById('profileMenu');

    if (btn) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', () => {
            menu.classList.add('hidden');
        });
    }
</script>


    </div>
</nav>

<!-- CONTENT -->
<div class="max-w-7xl mx-auto px-6 py-8">
    @yield('content')
</div>

</body>
</html>
