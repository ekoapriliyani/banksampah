<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Nasabah</h2>

        <form action="{{ route('nasabah.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="border p-2 w-full">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="border p-2 w-full"></textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="border p-2 w-full">
            </div>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>