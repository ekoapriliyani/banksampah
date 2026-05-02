<x-app-layout>

<div class="max-w-2xl mx-auto">

    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold">🚚 Minta Penjemputan</h2>

        <a href="{{ route('user.penjemputan') }}"
           class="bg-gray-200 px-4 py-2 rounded">
            ← Kembali
        </a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">

        <form method="POST" action="{{ route('user.penjemputan.store') }}">
            @csrf

            <!-- ALAMAT -->
            <input type="text" name="alamat" id="alamat"
                placeholder="Alamat"
                class="w-full mb-3 p-3 border rounded">

            <!-- MAP -->
            <div id="map" class="w-full h-64 mb-3"></div>

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <!-- TANGGAL -->
            <input type="date" name="tanggal"
                class="w-full mb-3 p-3 border rounded">

            <!-- 🔥 DROPDOWN -->
            <select name="jenis_sampah"
                class="w-full mb-3 p-3 border rounded" required>

                <option value="">-- Pilih Jenis Sampah --</option>

                @foreach($jenis as $j)
                    <option value="{{ strtolower($j->nama) }}">
                        {{ ucfirst($j->nama) }} (Rp {{ number_format($j->harga) }}/kg)
                    </option>
                @endforeach

            </select>

            <!-- BERAT -->
            <input type="number" name="perkiraan_berat"
                placeholder="Berat (Kg)"
                class="w-full mb-3 p-3 border rounded">

            <button class="bg-green-500 text-white w-full py-3 rounded">
                Kirim
            </button>

        </form>

    </div>

</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([-3.3186, 114.5944], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var marker;

    map.on('click', function(e) {

        if (marker) map.removeLayer(marker);

        marker = L.marker(e.latlng).addTo(map);

        document.getElementById('latitude').value = e.latlng.lat;
        document.getElementById('longitude').value = e.latlng.lng;

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('alamat').value = data.display_name;
        });
    });
</script>

</x-app-layout>