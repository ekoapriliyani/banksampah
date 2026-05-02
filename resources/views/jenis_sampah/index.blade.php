<x-app-layout>

    <!-- HEADER -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Jenis Sampah</h2>
            <p class="text-gray-500">Kelola jenis dan harga sampah</p>
        </div>

        <a href="{{ route('jenis-sampah.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
            + Tambah
        </a>
    </div>

    <!-- SEARCH -->
    <div class="mb-4">
        <input type="text" id="searchInput"
               placeholder="Cari jenis sampah..."
               class="w-full md:w-1/3 border rounded px-3 py-2 shadow-sm focus:ring focus:ring-blue-200">
    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Harga / Kg</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="tableBody" class="divide-y">
                @forelse ($data as $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ $d->nama }}
                    </td>

                    <td class="px-4 py-3 text-green-600 font-semibold">
                        Rp {{ number_format($d->harga, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <a href="{{ route('jenis-sampah.edit', $d->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm shadow">
                                Edit
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('jenis-sampah.destroy', $d->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm shadow">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-4 text-gray-500">
                        Data belum ada
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- SCRIPT SEARCH -->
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