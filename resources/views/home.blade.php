<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - Bank Sampah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<!-- NAVBAR -->
<nav class="flex justify-between items-center px-10 py-4 bg-gray-900 text-white shadow">
    <h1 class="text-xl font-bold">♻️ Bank Sampah</h1>

    <div class="space-x-6">
        <a href="{{ route('home') }}" class="text-green-400">Home</a>
        <a href="{{ route('tentang') }}" class="hover:text-green-400">Tentang</a>
        <a href="{{ route('kontak') }}" class="hover:text-green-400">Kontak</a>

        @auth
            <a href="/dashboard" class="bg-green-500 px-4 py-2 rounded">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="bg-green-500 px-4 py-2 rounded">Daftar</a>
        @endauth
    </div>
</nav>

<!-- HERO -->
<section class="flex items-center justify-between px-16 py-20 bg-green-500 text-white">
    <div class="max-w-xl">
        <h1 class="text-5xl font-bold mb-4">Bank Sampah Digital</h1>
        <p class="mb-6">Kelola sampah jadi uang 💰 dengan sistem modern</p>

        <a href="{{ route('register') }}"
           class="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold shadow">
            Daftar Sekarang
        </a>
    </div>

    <img src="{{ asset('images/anorganik.jpg') }}" class="w-80">
</section>

<!-- FITUR -->
<section class="py-16 px-10 text-center">
    <h2 class="text-3xl font-bold mb-10">Fitur Sistem</h2>

    <div class="grid md:grid-cols-3 gap-8">
        <div class="p-6 bg-white shadow rounded-lg">
            <h3 class="text-xl font-semibold mb-2">📦 Penjemputan</h3>
            <p>Ajukan penjemputan sampah dari rumah</p>
        </div>

        <div class="p-6 bg-white shadow rounded-lg">
            <h3 class="text-xl font-semibold mb-2">💰 Tabungan</h3>
            <p>Sampah jadi saldo</p>
        </div>

        <div class="p-6 bg-white shadow rounded-lg">
            <h3 class="text-xl font-semibold mb-2">📊 Monitoring</h3>
            <p>Pantau transaksi realtime</p>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-gray-900 text-white text-center py-6">
    © 2026 @SekaeWayan
</footer>

</body>
</html>