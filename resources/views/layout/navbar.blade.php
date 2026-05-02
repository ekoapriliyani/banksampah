<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sampah</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-xl font-bold text-green-600">
            ♻️ Bank Sampah
        </h1>

        <div class="space-x-6 font-medium">
            <a href="{{ route('home') }}" class="hover:text-green-600">Home</a>
            <a href="{{ route('tentang') }}" class="hover:text-green-600">Tentang</a>
            <a href="{{ route('kontak') }}" class="hover:text-green-600">Kontak</a>

            @auth
                <a href="{{ route('user.dashboard') }}" class="text-blue-500">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="text-blue-500">
                    Login
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- CONTENT (biar dorong footer ke bawah) -->
<main class="flex-grow">
    @yield('content')
</main>

<!-- FOOTER (selalu di bawah) -->
<footer class="bg-gray-900 text-white text-center py-6">
    <p>© 2026 @SekaeWayan</p>
</footer>

</body>
</html>