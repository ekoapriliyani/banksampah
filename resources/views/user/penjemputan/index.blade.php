<x-app-layout>

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                📦 Data Penjemputan
            </h2>
            <p class="text-gray-500 text-sm">
                Riwayat permintaan penjemputan Anda
            </p>
        </div>

        <a href="{{ route('user.penjemputan.create') }}"
           class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm transition">
            + Minta Penjemputan
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="border-b text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="text-left py-3">Tanggal</th>
                        <th class="text-left py-3">Alamat</th>
                        <th class="text-left py-3">Jenis</th>
                        <th class="text-left py-3">Berat</th>
                        <th class="text-left py-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $d)
                    <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="py-3">{{ $d->tanggal }}</td>
                        <td class="py-3">{{ $d->alamat }}</td>
                        <td class="py-3">{{ $d->jenis_sampah }}</td>
                        <td class="py-3">{{ $d->perkiraan_berat ?? '-' }} Kg</td>

                        <!-- STATUS -->
                        <td class="py-3">
                            @if($d->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Pending</span>
                            @elseif($d->status == 'diproses')
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Diproses</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Selesai</span>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            Belum ada permintaan penjemputan
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

</x-app-layout>