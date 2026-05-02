<x-app-layout>

<div class="mb-6">
    <h2 class="text-2xl font-bold">Dashboard Saya</h2>
    <p class="text-gray-500">Informasi tabungan sampah Anda</p>
</div>

<!-- 🔥 NOTIFIKASI PROFIL -->
@if($profilBelumLengkap)
<div class="mb-6 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded-lg shadow">
    ⚠️ Profil Anda belum lengkap!
    <a href="{{ route('profile.edit') }}" class="underline font-semibold ml-2">
        Lengkapi sekarang
    </a>
</div>
@endif

<!-- SALDO -->
<div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow mb-6">
    <h3 class="text-sm opacity-80">Saldo Anda</h3>
    <p class="text-3xl font-bold mt-2">
        Rp {{ number_format($saldo,0,',','.') }}
    </p>
</div>

<!-- TRANSAKSI -->
<div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-lg">Riwayat Transaksi</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">

            <thead class="border-b text-gray-500 dark:text-gray-400">
                <tr>
                    <th class="text-left py-2">Tanggal</th>
                    <th class="text-left py-2">Jenis Sampah</th>
                    <th class="text-left py-2">Berat</th>
                    <th class="text-left py-2">Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksi as $t)
                <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="py-2">
                        {{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}
                    </td>

                    <td class="py-2">
                        {{ $t->jenisSampah->nama ?? '-' }}
                    </td>

                    <td class="py-2">
                        {{ $t->berat }} Kg
                    </td>

                    <td class="py-2 text-green-600 font-semibold">
                        Rp {{ number_format($t->total,0,',','.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-400">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

</x-app-layout>