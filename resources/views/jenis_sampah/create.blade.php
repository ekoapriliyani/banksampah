<x-app-layout>

<h2 class="text-xl font-bold mb-4">Tambah Jenis Sampah</h2>

<form action="{{ route('jenis-sampah.store') }}" method="POST">
@csrf

<input type="text" name="nama" placeholder="Nama" class="border p-2 w-full mb-3">
<input type="number" name="harga" placeholder="Harga/kg" class="border p-2 w-full mb-3">

<button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>

</form>

</x-app-layout>