<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bank Sampah') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

<div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white dark:bg-gray-800 text-gray-800 dark:text-white p-5 shadow-xl">

        <!-- LOGO -->
        <h2 class="text-2xl font-bold mb-8 flex items-center gap-2">
            ♻️
            <span class="text-blue-600">BANK</span>
            <span class="text-red-500">SAMPAH</span>
        </h2>

        <nav class="space-y-6">

            {{-- ADMIN --}}
            @if(auth()->user()->role == 'admin')
            <div>
                <p class="text-xs text-gray-400 mb-2 uppercase">Admin Menu</p>

                <ul class="space-y-2">
                    <li>
                        <a href="/dashboard"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('dashboard') ? 'bg-blue-500 text-white' : 'hover:bg-blue-100 dark:hover:bg-gray-700' }}">
                            📊 Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="/nasabah"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('nasabah*') ? 'bg-blue-500 text-white' : 'hover:bg-blue-100 dark:hover:bg-gray-700' }}">
                            👤 Nasabah
                        </a>
                    </li>

                    <li>
                        <a href="/jenis-sampah"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('jenis-sampah*') ? 'bg-blue-500 text-white' : 'hover:bg-blue-100 dark:hover:bg-gray-700' }}">
                            ♻️ Jenis Sampah
                        </a>
                    </li>

                    <li>
                        <a href="/transaksi"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('transaksi*') ? 'bg-blue-500 text-white' : 'hover:bg-blue-100 dark:hover:bg-gray-700' }}">
                            💰 Transaksi
                        </a>
                    </li>

                    <li>
                        <a href="/laporan"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('laporan') ? 'bg-blue-500 text-white' : 'hover:bg-blue-100 dark:hover:bg-gray-700' }}">
                            📄 Laporan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.penjemputan') }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('admin/penjemputan*') ? 'bg-blue-500 text-white' : 'hover:bg-blue-100 dark:hover:bg-gray-700' }}">
                            🚚 Penjemputan
                        </a>
                    </li>
                </ul>
            </div>
            @endif

            {{-- USER --}}
            @if(auth()->user()->role == 'user')
            <div>
                <p class="text-xs text-gray-400 mb-2 uppercase">User Menu</p>

                <ul class="space-y-2">
                    <li>
                        <a href="/user/dashboard"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('user/dashboard') ? 'bg-green-500 text-white' : 'hover:bg-green-100 dark:hover:bg-gray-700' }}">
                            🏠 Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="/user/transaksi"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('user/transaksi*') ? 'bg-green-500 text-white' : 'hover:bg-green-100 dark:hover:bg-gray-700' }}">
                            📜 Transaksi Saya
                        </a>
                    </li>

                    <li>
                        <a href="/user/penjemputan"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('user/penjemputan*') ? 'bg-green-500 text-white' : 'hover:bg-green-100 dark:hover:bg-gray-700' }}">
                            🚛 Penjemputan
                        </a>
                    </li>
                </ul>
            </div>
            @endif

            {{-- ACCOUNT --}}
            <div>
                <p class="text-xs text-gray-400 mb-2 uppercase">Account</p>

                <ul class="space-y-2">

                    <li>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg
                           {{ request()->is('profile') ? 'bg-indigo-500 text-white' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                            👤 Profile
                        </a>
                    </li>

                    <!-- LOGOUT -->
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-red-500 hover:bg-red-100 dark:hover:bg-gray-700">
                                🚪 Logout
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

        </nav>
    </aside>

    <!-- CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white dark:bg-gray-800 shadow px-10 py-4 flex justify-between items-center">

            <h1 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                Sistem Bank Sampah
            </h1>

            <!-- 🔥 DIGESER KE TENGAH -->
            <div class="flex items-center gap-4 mr-10">

                <button onclick="toggleDark()" 
                    class="bg-gray-200 dark:bg-gray-700 px-3 py-1 rounded text-sm">
                    🌙
                </button>

                <span class="text-gray-600 dark:text-gray-200 font-medium">
                    {{ Auth::user()->name }}
                </span>

            </div>

        </header>

        <!-- MAIN -->
        <main class="p-6 text-gray-800 dark:text-gray-200">
            {{ $slot }}
        </main>

    </div>

</div>

<script>
    if (localStorage.getItem('dark') === 'true') {
        document.documentElement.classList.add('dark');
    }

    function toggleDark() {
        let html = document.documentElement;
        html.classList.toggle('dark');
        localStorage.setItem('dark', html.classList.contains('dark'));
    }
</script>

</body>
</html>