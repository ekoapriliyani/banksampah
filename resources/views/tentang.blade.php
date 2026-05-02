<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang - Bank Sampah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-green-50 to-gray-100">

<!-- ================= NAVBAR MODERN ================= -->
<nav class="flex justify-between items-center px-10 py-4 bg-gray-900 text-white shadow-lg">

    <h1 class="text-xl font-bold tracking-wide">
        ♻️ Bank Sampah
    </h1>

    <div class="flex items-center gap-6">

        <a href="{{ route('home') }}" class="hover:text-green-400 transition">Home</a>
        <a href="{{ route('tentang') }}" class="text-green-400 font-semibold">Tentang</a>
        <a href="{{ route('kontak') }}" class="hover:text-green-400 transition">Kontak</a>

        @auth
            <a href="/dashboard"
               class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg shadow transition">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="hover:text-green-400">Login</a>
            <a href="{{ route('register') }}"
               class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded-lg shadow transition">
                Daftar
            </a>
        @endauth
    </div>

</nav>

<!-- ================= HERO ================= -->
<section class="text-center py-16 px-6">

    <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-800">
        Tentang Bank Sampah Digital
    </h1>

    <p class="max-w-2xl mx-auto text-gray-600 text-lg">
        Platform digital untuk membantu masyarakat mengelola sampah menjadi
        <span class="text-green-600 font-semibold">nilai ekonomi</span> sekaligus
        menjaga lingkungan tetap bersih dan sehat.
    </p>

</section>

<!-- ================= FITUR ================= -->
<section class="grid md:grid-cols-3 gap-6 px-10 pb-16">

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">
        <div class="text-3xl mb-3">📊</div>
        <h3 class="font-semibold mb-2">Manajemen Sampah</h3>
        <p class="text-gray-500 text-sm">
            Kelola data sampah, transaksi, dan nasabah secara mudah dan cepat.
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">
        <div class="text-3xl mb-3">💰</div>
        <h3 class="font-semibold mb-2">Nilai Ekonomi</h3>
        <p class="text-gray-500 text-sm">
            Sampah yang disetor akan dikonversi menjadi saldo tabungan.
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">
        <div class="text-3xl mb-3">🌱</div>
        <h3 class="font-semibold mb-2">Edukasi Lingkungan</h3>
        <p class="text-gray-500 text-sm">
            Meningkatkan kesadaran masyarakat tentang pentingnya daur ulang.
        </p>
    </div>

</section>

<!-- ================= EDUKASI SAMPAH ================= -->
<section class="px-10 py-10 bg-white">

    <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">
        Edukasi Jenis Sampah
    </h2>

    <div class="grid md:grid-cols-3 gap-8">

        <!-- ORGANIK -->
        <div class="bg-green-50 rounded-xl shadow hover:shadow-lg transition p-4">
            <img src="{{ asset('images/organik.jpg') }}"
                 class="w-full h-44 object-cover rounded-lg">

            <h3 class="mt-4 font-bold text-green-700">🌿 Sampah Organik</h3>

            <p class="text-sm text-gray-600 mt-2">
                Sampah yang berasal dari makhluk hidup dan mudah terurai.
            </p>

            <ul class="text-sm text-gray-600 mt-2 list-disc ml-4">
                <li>Sisa makanan</li>
                <li>Daun kering</li>
                <li>Kulit buah</li>
            </ul>

            <p class="text-xs mt-3 text-gray-500 italic">
                💡 Bisa dijadikan kompos
            </p>
        </div>

        <!-- ANORGANIK -->
        <div class="bg-blue-50 rounded-xl shadow hover:shadow-lg transition p-4">
            <img src="{{ asset('images/anorganik.jpg') }}"
                 class="w-full h-44 object-cover rounded-lg">

            <h3 class="mt-4 font-bold text-blue-700">♻️ Sampah Anorganik</h3>

            <p class="text-sm text-gray-600 mt-2">
                Sampah yang sulit terurai namun bisa didaur ulang.
            </p>

            <ul class="text-sm text-gray-600 mt-2 list-disc ml-4">
                <li>Botol plastik</li>
                <li>Kaca</li>
                <li>Kaleng</li>
            </ul>

            <p class="text-xs mt-3 text-gray-500 italic">
                💡 Bernilai jual tinggi
            </p>
        </div>

        <!-- B3 -->
        <div class="bg-red-50 rounded-xl shadow hover:shadow-lg transition p-4">
            <img src="{{ asset('images/b3.jpg') }}"
                 class="w-full h-44 object-cover rounded-lg">

            <h3 class="mt-4 font-bold text-red-700">⚠️ Sampah B3</h3>

            <p class="text-sm text-gray-600 mt-2">
                Sampah berbahaya yang dapat mencemari lingkungan.
            </p>

            <ul class="text-sm text-gray-600 mt-2 list-disc ml-4">
                <li>Baterai</li>
                <li>Lampu neon</li>
                <li>Limbah kimia</li>
            </ul>

            <p class="text-xs mt-3 text-gray-500 italic">
                ⚠️ Harus penanganan khusus
            </p>
        </div>

    </div>

</section>

<!-- ================= CTA ================= -->
<section class="text-center py-16">

    <h2 class="text-2xl font-bold mb-3">
        Yuk Mulai Kelola Sampahmu!
    </h2>

    <p class="text-gray-500 mb-6">
        Jadikan sampah sebagai peluang, bukan masalah.
    </p>

    <a href="{{ route('register') }}"
       class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg shadow">
        Daftar Sekarang
    </a>

</section>

<!-- ================= DEVELOPER ================= -->
<section class="text-center pb-16">

    <img src="{{ asset('images/profil.jpg') }}"
         class="w-32 h-32 mx-auto rounded-full object-cover shadow-lg">

    <p class="mt-4 font-semibold text-gray-700">Developer</p>
    <p class="text-gray-500">Sekae Wayan</p>

</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-900 text-white text-center py-6 mt-10">
    © 2026 - Bank Sampah Digital | @SekaeWayan
</footer>

</body>
</html>