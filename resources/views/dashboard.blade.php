<x-app-layout>

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            Dashboard
        </h2>
        <p class="text-gray-500 dark:text-gray-400">
            Ringkasan data Bank Sampah
        </p>

        <!-- 🔥 NOTIF PENJEMPUTAN -->
        @if(($notifPenjemputan ?? 0) > 0)
        <div class="mt-3 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg shadow-sm">
            🔔 Ada <b>{{ $notifPenjemputan }}</b> permintaan penjemputan baru!
        </div>
        @endif

    </div>

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <!-- NASABAH -->
        <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-lg transition flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400">Total Nasabah</p>
                <h3 class="text-3xl font-bold text-blue-600">
                    {{ $totalNasabah ?? 0 }}
                </h3>
            </div>
            <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full text-xl">
                👤
            </div>
        </div>

        <!-- TRANSAKSI -->
        <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-lg transition flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400">Total Transaksi</p>
                <h3 class="text-3xl font-bold text-green-600">
                    {{ $totalTransaksi ?? 0 }}
                </h3>
            </div>
            <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full text-xl">
                💰
            </div>
        </div>

        <!-- SALDO -->
        <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-lg transition flex items-center justify-between">
            <div>
                <p class="text-gray-500 dark:text-gray-400">Total Saldo</p>
                <h3 class="text-3xl font-bold text-red-500">
                    Rp {{ number_format($totalSaldo ?? 0, 0, ',', '.') }}
                </h3>
            </div>
            <div class="bg-red-100 dark:bg-red-900 p-3 rounded-full text-xl">
                💳
            </div>
        </div>

    </div>

    <!-- GRID BAWAH -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- INFO -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-3 text-gray-800 dark:text-white">
                Informasi
            </h3>
            <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                Sistem Bank Sampah membantu mengelola sampah menjadi nilai ekonomi.
                Warga dapat menabung dari hasil sampah yang disetorkan.
            </p>
        </div>

        <!-- TRANSAKSI TERBARU -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-lg font-bold mb-3 text-gray-800 dark:text-white">
                Transaksi Terbaru
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-gray-500 dark:text-gray-400 border-b">
                        <tr>
                            <th class="text-left py-2">Nasabah</th>
                            <th class="text-left py-2">Total</th>
                            <th class="text-left py-2">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksiTerbaru ?? [] as $t)
                        <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="py-2 text-gray-700 dark:text-gray-200">
                                {{ $t->nasabah->nama ?? '-' }}
                            </td>
                            <td class="py-2 text-green-600 font-semibold">
                                Rp {{ number_format($t->total,0,',','.') }}
                            </td>
                            <td class="py-2 text-gray-600 dark:text-gray-300">
                                {{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-3 text-gray-500">
                                Belum ada transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</x-app-layout>