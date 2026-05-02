<x-app-layout>

<h2 class="text-xl font-bold mb-4">Tambah Transaksi</h2>

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

<select name="nasabah_id" class="border p-2 w-full mb-3">
    <option value="">Pilih Nasabah</option>
    @foreach($nasabah as $n)
    <option value="{{ $n->id }}">{{ $n->nama }}</option>
    @endforeach
</select>

<select name="jenis_sampah_id" id="jenis" class="border p-2 w-full mb-3">
    <option value="">Pilih Sampah</option>
    @foreach($jenis as $j)
    <option value="{{ $j->id }}" data-harga="{{ $j->harga }}">
        {{ $j->nama }}
    </option>
    @endforeach
</select>

<input type="number" step="0.1" id="berat" name="berat" placeholder="Berat (kg)"
class="border p-2 w-full mb-3">

<input type="text" id="total" placeholder="Total" readonly
class="border p-2 w-full mb-3 bg-gray-100">

<button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>

</form>

<script>
let jenis = document.getElementById('jenis');
let berat = document.getElementById('berat');
let total = document.getElementById('total');

function hitung(){
    let harga = jenis.options[jenis.selectedIndex]?.dataset?.harga || 0;
    total.value = berat.value * harga;
}

jenis.addEventListener('change', hitung);
berat.addEventListener('keyup', hitung);
</script>

</x-app-layout>