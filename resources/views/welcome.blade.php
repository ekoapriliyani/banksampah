<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bank Sampah</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
html { scroll-behavior: smooth; }

/* animasi */
.fade {
    opacity: 0;
    transform: translateY(60px);
    transition: 0.8s;
}
.fade.show {
    opacity: 1;
    transform: translateY(0);
}

/* blob */
.blob {
    position: absolute;
    width: 400px;
    height: 400px;
    background: #22c55e;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.4;
    animation: blob 8s infinite alternate;
}
@keyframes blob {
    from { transform: translate(0,0) scale(1); }
    to { transform: translate(80px,-60px) scale(1.2); }
}

/* hover */
.glow:hover {
    box-shadow: 0 15px 40px rgba(34,197,94,0.5);
    transform: scale(1.05);
}

/* float */
.float {
    animation: float 3s ease-in-out infinite;
}
@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}
</style>
</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<nav id="nav"
class="fixed w-full z-50 flex justify-between items-center px-10 py-4 bg-gray-900 text-white shadow-lg">

<h1 class="text-xl font-bold">♻️ Bank Sampah</h1>

<div class="space-x-6">
<a href="#home" class="hover:text-green-400">Home</a>
<a href="#fitur" class="hover:text-green-400">Fitur</a>
<a href="#tentang" class="hover:text-green-400">Tentang</a>
<a href="#kontak" class="hover:text-green-400">Kontak</a>

@auth
<a href="/dashboard" class="bg-green-500 px-4 py-2 rounded">Dashboard</a>
@else
<a href="{{ route('login') }}">Login</a>
<a href="{{ route('register') }}" class="bg-green-500 px-4 py-2 rounded">Daftar</a>
@endauth
</div>
</nav>

<!-- HERO -->
<section id="home"
class="relative min-h-screen flex flex-col md:flex-row items-center justify-between px-16 pt-32 text-white bg-gradient-to-r from-green-600 to-green-400 overflow-hidden">

<div class="blob top-0 left-0"></div>

<div class="z-10 max-w-xl fade">
<h1 class="text-5xl font-bold mb-6">
Kelola Sampah Jadi Uang 💰
</h1>

<p class="mb-6 text-lg">
Sistem digital modern untuk mengubah sampah jadi penghasilan
</p>

<a href="{{ route('register') }}"
class="bg-white text-green-600 px-6 py-3 rounded-lg font-bold shadow hover:bg-gray-200">
Mulai Sekarang 🚀
</a>
</div>

<img src="{{ asset('images/organik.jpg') }}"
class="w-96 rounded-xl shadow-xl float z-10 mt-10 md:mt-0">

</section>

<!-- FITUR -->
<section id="fitur" class="py-24 px-10 bg-white text-center">

<h2 class="text-4xl font-bold mb-16 fade">Fitur Keren 🔥</h2>

<div class="grid md:grid-cols-3 gap-10">

<div class="bg-gray-100 p-8 rounded-xl shadow transition glow fade">
<h3 class="text-xl font-bold mb-3">📊 Dashboard</h3>
<p>Monitoring data real-time</p>
</div>

<div class="bg-gray-100 p-8 rounded-xl shadow transition glow fade">
<h3 class="text-xl font-bold mb-3">🚛 Penjemputan</h3>
<p>Request jemput sampah</p>
</div>

<div class="bg-gray-100 p-8 rounded-xl shadow transition glow fade">
<h3 class="text-xl font-bold mb-3">📄 Laporan</h3>
<p>Laporan + print modern</p>
</div>

</div>
</section>

<!-- JENIS -->
<section class="py-24 px-10 bg-gray-50 text-center">

<h2 class="text-4xl font-bold mb-16 fade">Jenis Sampah ♻️</h2>

<div class="grid md:grid-cols-3 gap-10">

<div class="bg-white p-6 rounded-xl shadow hover:scale-105 transition fade">
<img src="{{ asset('images/organik.jpg') }}" class="rounded mb-4">
<h3 class="font-bold text-lg">Organik</h3>
</div>

<div class="bg-white p-6 rounded-xl shadow hover:scale-105 transition fade">
<img src="{{ asset('images/anorganik.jpg') }}" class="rounded mb-4">
<h3 class="font-bold text-lg">Anorganik</h3>
</div>

<div class="bg-white p-6 rounded-xl shadow hover:scale-105 transition fade">
<img src="{{ asset('images/b3.jpg') }}" class="rounded mb-4">
<h3 class="font-bold text-lg">B3</h3>
</div>

</div>
</section>

<!-- TENTANG -->
<section id="tentang" class="py-24 px-10 bg-white text-center fade">
<h2 class="text-4xl font-bold mb-6">Tentang</h2>
<p class="max-w-2xl mx-auto text-gray-600">
Aplikasi ini membantu masyarakat mengelola sampah menjadi nilai ekonomi.
</p>
</section>

<!-- CTA -->
<section class="py-20 bg-green-500 text-white text-center fade">
<h2 class="text-3xl font-bold mb-4">Ayo Mulai Sekarang!</h2>
<a href="{{ route('register') }}"
class="bg-white text-green-600 px-6 py-3 rounded-lg font-bold">
Gabung Sekarang
</a>
</section>

<!-- KONTAK -->
<section id="kontak" class="py-24 px-10 bg-gray-50 text-center fade">
<h2 class="text-4xl font-bold mb-6">Kontak</h2>
<p>Email: sekae@example.com</p>
<p>WA: 08xxxxxxxxxx</p>
<p>Banjarmasin</p>
</section>

<!-- FOOTER -->
<footer class="bg-gray-900 text-white text-center py-6">
© 2026 @SekaeWayan
</footer>

<!-- SCRIPT -->
<script>

// animasi muncul saat scroll
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
});

document.querySelectorAll('.fade').forEach(el => observer.observe(el));

// efek navbar scroll
window.addEventListener('scroll', () => {
    const nav = document.getElementById('nav');
    if (window.scrollY > 50) {
        nav.classList.add('bg-gray-900','shadow-xl');
    } else {
        nav.classList.remove('shadow-xl');
    }
});

</script>

</body>
</html>