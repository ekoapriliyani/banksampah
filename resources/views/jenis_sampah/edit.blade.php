<x-app-layout>

<h2 class="text-xl font-bold mb-4">Edit Jenis Sampah</h2>

<form action="{{ route('jenis-sampah.update', $data->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama" value="{{ $data->nama }}" class="border p-2 w-full mb-3">
<input type="number" name="harga" value="{{ $data->harga }}" class="border p-2 w-full mb-3">

<button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>

</form>

</x-app-layout>