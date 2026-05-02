<x-app-layout>

    <!-- HEADER -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Transaksi</h2>
            <p class="text-gray-500">Data setoran sampah nasabah</p>
        </div>

        <a href="{{ route('transaksi.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
            + Tambah
        </a>
    </div>

    <!-- SEARCH -->
    <div class="mb-4">
        <input type="text" id="searchInput"
               placeholder="Cari nasabah / jenis sampah..."
               class="w-full md:w-1/3 border rounded px-3 py-2 shadow-sm focus:ring focus:ring-blue-200">
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Nasabah</th>
                    <th class="px-4 py-3">Jenis Sampah</th>
                    <th class="px-4 py-3">Berat</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="tableBody" class="divide-y">
                @forelse($data as $d)
                <tr class="hover:bg-gray-50 transition">
                    
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $d->nasabah->nama }}
                    </td>

                    <td class="px-4 py-3 text-gray-600">
                        {{ $d->jenisSampah->nama }}
                    </td>

                    <td class="px-4 py-3 text-gray-600">
                        {{ $d->berat }} kg
                    </td>

                    <td class="px-4 py-3 text-green-600 font-semibold">
                        Rp {{ number_format($d->total, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-3 text-gray-500">
                        {{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}
                    </td>

                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('transaksi.destroy',$d->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm shadow">
                                Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- SEARCH SCRIPT -->
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            let value = this.value.toLowerCase();
            let rows = document.querySelectorAll('#tableBody tr');

            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
            });
        });
    </script>

</x-app-layout>