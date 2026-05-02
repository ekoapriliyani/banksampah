<x-app-layout>

<h2 class="text-xl font-bold mb-4">Setor Sampah</h2>

@if(session('success'))
<div class="mb-3 p-2 bg-green-100 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('user.setor.store') }}">
@csrf

<div class="mb-3">
    <label>Jenis Sampah</label>
    <select name="jenis_sampah_id" class="w-full border p-2 rounded">
        @foreach($jenis as $j)
            <option value="{{ $j->id }}">
                {{ $j->nama }} - Rp {{ number_format($j->harga) }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Berat (Kg)</label>
    <input type="number" name="berat" class="w-full border p-2 rounded">
</div>

<button class="bg-blue-500 text-white px-4 py-2 rounded">
    Kirim
</button>

</form>

</x-app-layout>