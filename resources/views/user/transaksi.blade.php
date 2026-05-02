<x-app-layout>

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            Riwayat Transaksi
        </h2>
        <p class="text-gray-500 dark:text-gray-400">
            Data transaksi tabungan sampah Anda
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <!-- HEAD -->
                <thead class="text-gray-500 dark:text-gray-400 border-b">
                    <tr>
                        <th class="text-left py-3">No</th>
                        <th class="text-left py-3">Tanggal</th>
                        <th class="text-left py-3">Jenis Sampah</th>
                        <th class="text-left py-3">Berat (Kg)</th>
                        <th class="text-left py-3">Total</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody>

                    @forelse ($transaksi as $i => $t)
                    <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                        <td class="py-3 text-gray-700 dark:text-gray-200">
                            {{ $i + 1 }}
                        </td>

                        <td class="py-3 text-gray-600 dark:text-gray-300">
                            {{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}
                        </td>

                        <td class="py-3 text-gray-700 dark:text-gray-200">
                            {{ $t->jenisSampah->nama ?? '-' }}
                        </td>

                        <td class="py-3 text-gray-700 dark:text-gray-200">
                            {{ $t->berat }} Kg
                        </td>

                        <td class="py-3 text-green-600 font-semibold">
                            Rp {{ number_format($t->total, 0, ',', '.') }}
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</x-app-layout>