<x-app-layout>

    <!-- LEAFLET -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Data Penjemputan</h2>
        <p class="text-gray-500">Permintaan penjemputan dari masyarakat</p>

        <!-- 🔥 NOTIF PENJEMPUTAN BARU -->
        @if($data->where('status','pending')->count() > 0)
        <div class="mt-3 p-3 bg-red-100 text-red-700 rounded-lg">
            🔔 Ada {{ $data->where('status','pending')->count() }} penjemputan baru!
        </div>
        @endif
    </div>

    <!-- NOTIF SUCCESS -->
    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <!-- NOTIF ERROR -->
    @if(session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
        {{ session('error') }}
    </div>
    @endif

    <!-- TABLE -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">

        <div class="overflow-x-auto">
            <table class="w-full text-sm table-fixed">

                <thead class="border-b text-gray-500">
                    <tr>
                        <th class="py-2 w-10">No</th>
                        <th class="py-2 w-32">User</th>
                        <th class="py-2 w-56">Alamat</th>
                        <th class="py-2 w-28">Tanggal</th>
                        <th class="py-2 w-32">Jenis</th>
                        <th class="py-2 w-24">Berat</th>
                        <th class="py-2 w-28">Status</th>
                        <th class="py-2 w-56">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $i => $d)
                    <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700">

                        <td class="py-3">{{ $i+1 }}</td>

                        <td class="py-3">
                            {{ $d->user->name ?? '-' }}
                        </td>

                        <td class="py-3">
                            <div class="max-w-[220px] break-words text-sm">
                                {{ $d->alamat }}
                            </div>
                        </td>

                        <td class="py-3">
                            {{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}
                        </td>

                        <td class="py-3">{{ $d->jenis_sampah }}</td>

                        <td class="py-3">
                            {{ $d->perkiraan_berat ?? '-' }} Kg
                        </td>

                        <!-- STATUS -->
                        <td class="py-3">
                            @if($d->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">⏳ Pending</span>
                            @elseif($d->status == 'proses')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">🚛 Proses</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">✅ Selesai</span>
                            @endif
                        </td>

                        <!-- AKSI -->
                        <td class="py-3 flex flex-wrap gap-2">

                            <!-- PROSES -->
                            @if($d->status == 'pending')
                            <form method="POST" action="{{ route('admin.penjemputan.update', $d->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="proses">
                                <button class="bg-blue-500 text-white px-3 py-1 rounded text-xs hover:bg-blue-600">
                                    Proses
                                </button>
                            </form>
                            @endif

                            <!-- SELESAI -->
                            @if($d->status == 'proses')
                            <form method="POST" action="{{ route('admin.penjemputan.update', $d->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="selesai">
                                <button class="bg-green-500 text-white px-3 py-1 rounded text-xs hover:bg-green-600">
                                    Selesai
                                </button>
                            </form>
                            @endif

                            <!-- RUTE -->
                            @if($d->latitude && $d->longitude)
                            <a href="https://www.google.com/maps?q={{ $d->latitude }},{{ $d->longitude }}"
                               target="_blank"
                               class="bg-gray-600 text-white px-3 py-1 rounded text-xs hover:bg-gray-700">
                                📍 Rute
                            </a>
                            @endif

                            <!-- 🔥 HAPUS -->
                            <form method="POST" action="{{ route('admin.penjemputan.delete', $d->id) }}">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin hapus data ini?')"
                                    class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-6 text-gray-500">
                            Belum ada data penjemputan
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <!-- MAP -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mt-6">
        <h3 class="font-bold mb-3">📍 Peta Penjemputan</h3>
        <div id="map" class="w-full h-[400px] rounded-lg"></div>
    </div>

    <!-- SCRIPT MAP -->
    <script>
        var map = L.map('map').setView([-3.3167, 114.5900], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var data = @json($data);

        var bounds = [];

        var colors = {
            pending: 'red',
            proses: 'orange',
            selesai: 'green'
        };

        data.forEach(function(item) {

            if (item.latitude && item.longitude) {

                bounds.push([item.latitude, item.longitude]);

                var icon = L.icon({
                    iconUrl: `https://maps.google.com/mapfiles/ms/icons/${colors[item.status]}-dot.png`,
                    iconSize: [32, 32]
                });

                var marker = L.marker([item.latitude, item.longitude], {icon: icon}).addTo(map);

                marker.bindPopup(`
                    <b>${item.user ? item.user.name : '-'}</b><br>
                    ${item.alamat}<br>
                    Status: ${item.status}<br><br>

                    <a href="https://www.google.com/maps?q=${item.latitude},${item.longitude}" 
                       target="_blank"
                       style="color:blue;font-weight:bold;">
                       🚀 Lihat Rute
                    </a>
                `);
            }

        });

        if (bounds.length > 0) {
            map.fitBounds(bounds);
        }
    </script>

</x-app-layout>