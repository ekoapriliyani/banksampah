<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak - Bank Sampah</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ICON (Heroicons CDN) -->
    <script src="https://unpkg.com/heroicons@2.0.13/dist/heroicons.min.js"></script>
</head>

<body class="bg-gradient-to-br from-green-50 to-gray-100">

<!-- ================= NAVBAR ================= -->
<nav class="flex justify-between items-center px-10 py-4 bg-gray-900 text-white shadow-lg">

    <h1 class="text-xl font-bold tracking-wide">
        ♻️ Bank Sampah
    </h1>

    <div class="flex items-center gap-6">
        <a href="{{ route('home') }}" class="hover:text-green-400">Home</a>
        <a href="{{ route('tentang') }}" class="hover:text-green-400">Tentang</a>
        <a href="{{ route('kontak') }}" class="text-green-400 font-semibold">Kontak</a>

        @auth
            <a href="/dashboard"
               class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg shadow">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}"
               class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg shadow">
                Daftar
            </a>
        @endauth
    </div>

</nav>

<!-- ================= HERO ================= -->
<section class="grid md:grid-cols-2 items-center px-10 py-16 gap-10">

    <!-- TEXT -->
    <div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">
            Hubungi Kami
        </h1>

        <p class="text-gray-600 mb-6">
            Jika ada pertanyaan, saran, atau ingin bekerja sama,
            silakan hubungi kami melalui kontak di bawah ini.
        </p>

        <div class="space-y-3 text-gray-700">
            <p>📧 Email: <span class="font-semibold">tupaikilat@example.com</span></p>
            <p>📱 WhatsApp: <span class="font-semibold">086693729234</span></p>
            <p>📍 Lokasi: <span class="font-semibold">Banjarmasin</span></p>
        </div>

        <!-- SOSIAL MEDIA -->
        <div class="flex gap-4 mt-6">

            <a href="#" class="bg-blue-500 text-white p-3 rounded-full hover:scale-110 transition">
                🌐
            </a>

            <a href="#" class="bg-pink-500 text-white p-3 rounded-full hover:scale-110 transition">
                📸
            </a>

            <a href="#" class="bg-green-500 text-white p-3 rounded-full hover:scale-110 transition">
                💬
            </a>

            <a href="#" class="bg-black text-white p-3 rounded-full hover:scale-110 transition">
                ▶️
            </a>

        </div>
    </div>

    <!-- GAMBAR -->
    <div>
        <img src="{{ asset('images/kontakk.jpg') }}"
             class="w-full rounded-xl shadow-lg object-cover">
    </div>

</section>

<!-- ================= FORM KONTAK ================= -->
<section class="bg-white py-16 px-10">

    <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">
        Kirim Pesan
    </h2>

    <div class="max-w-3xl mx-auto bg-gray-50 p-8 rounded-xl shadow">

        <form class="space-y-4">

            <input type="text" placeholder="Nama Lengkap"
                class="w-full border px-4 py-2 rounded focus:ring-2 focus:ring-green-400">

            <input type="email" placeholder="Email"
                class="w-full border px-4 py-2 rounded focus:ring-2 focus:ring-green-400">

            <textarea rows="4" placeholder="Pesan"
                class="w-full border px-4 py-2 rounded focus:ring-2 focus:ring-green-400"></textarea>

            <button type="submit"
                class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded shadow">
                Kirim Pesan
            </button>

        </form>

    </div>

</section>

<!-- ================= INFO TAMBAHAN ================= -->
<section class="grid md:grid-cols-3 gap-6 px-10 py-16">

    <div class="bg-white p-6 rounded-xl shadow text-center">
        <div class="text-3xl mb-2">📍</div>
        <h3 class="font-semibold">Alamat</h3>
        <p class="text-gray-500 text-sm">Banjarmasin, Kalimantan Selatan</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow text-center">
        <div class="text-3xl mb-2">⏰</div>
        <h3 class="font-semibold">Jam Operasional</h3>
        <p class="text-gray-500 text-sm">Senin - Jumat (08:00 - 16:00)</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow text-center">
        <div class="text-3xl mb-2">📞</div>
        <h3 class="font-semibold">Layanan</h3>
        <p class="text-gray-500 text-sm">Respons cepat & ramah</p>
    </div>

</section>

<!-- ================= MAP ================= -->
<section class="px-10 pb-16">
    <h2 class="text-2xl font-bold text-center mb-6">Lokasi Kami</h2>

    <iframe 
        src="https://maps.google.com/maps?q=banjarmasin&t=&z=13&ie=UTF8&iwloc=&output=embed"
        class="w-full h-[350px] rounded-xl shadow">
    </iframe>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-900 text-white text-center py-6">
    © 2026 - Bank Sampah Digital | @SekaeWayan
</footer>

</body>
</html>