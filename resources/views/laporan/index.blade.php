<!-- ================= FORM INPUT PRINT ================= -->
<div id="formPrint" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 print:hidden">

    <div class="bg-white rounded-xl w-full max-w-sm p-4 shadow-2xl">

        <h3 class="text-base font-semibold mb-3 text-gray-700">
            📝 Data Laporan
        </h3>

        <div class="space-y-2">

            <!-- INPUT LOGO -->
            <input id="logo" type="file" accept="image/*"
                class="w-full border px-3 py-1.5 text-sm rounded">

            <input id="alamat" type="text" placeholder="Alamat Instansi"
                class="w-full border px-3 py-1.5 text-sm rounded">

            <input id="jalan" type="text" placeholder="Jalan"
                class="w-full border px-3 py-1.5 text-sm rounded">

            <input id="nomor" type="text" placeholder="Nomor"
                class="w-full border px-3 py-1.5 text-sm rounded">

            <input id="tempat" type="text" placeholder="Tempat"
                class="w-full border px-3 py-1.5 text-sm rounded">

            <input id="tanggal" type="date"
                class="w-full border px-3 py-1.5 text-sm rounded">

            <input id="pimpinan" type="text" placeholder="Nama Pimpinan"
                class="w-full border px-3 py-1.5 text-sm rounded">

        </div>

        <div class="flex justify-end gap-2 mt-4">
            <button onclick="closeForm()"
                class="px-3 py-1 text-sm bg-gray-400 text-white rounded">
                Batal
            </button>

            <button onclick="prosesPrint()"
                class="px-3 py-1 text-sm bg-green-600 text-white rounded">
                Print
            </button>
        </div>

    </div>
</div>


<x-app-layout>

    <!-- HEADER -->
    <div class="mb-6 flex justify-between items-center print:hidden">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Transaksi</h2>
            <p class="text-gray-500">Data seluruh transaksi bank sampah</p>
        </div>

        <button onclick="openForm()"
            class="bg-green-600 text-white px-4 py-2 rounded shadow">
            🖨️ Print
        </button>
    </div>

    <!-- 🔥 KOP SURAT FIX -->
    <div class="print-header items-center gap-4 mb-4 border-b pb-2">

        <!-- LOGO -->
        <img id="printLogo" src="" class="w-16 h-16 object-contain hidden">

        <!-- TEXT -->
        <div class="text-center w-full">
            <h1 class="text-xl font-bold">BANK SAMPAH DIGITAL</h1>
            <p id="printAlamat"></p>
            <h2 class="text-lg font-semibold mt-1">LAPORAN TRANSAKSI</h2>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left border">
            <thead class="bg-gray-100 text-gray-700 text-xs uppercase">
                <tr>
                    <th class="px-4 py-3 border">No</th>
                    <th class="px-4 py-3 border">Nasabah</th>
                    <th class="px-4 py-3 border">Jenis Sampah</th>
                    <th class="px-4 py-3 border">Berat (kg)</th>
                    <th class="px-4 py-3 border">Total (Rp)</th>
                    <th class="px-4 py-3 border">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @php $no = 1; $grandTotal = 0; @endphp

                @forelse($data as $d)
                <tr>
                    <td class="px-4 py-2 border text-center">{{ $no++ }}</td>

                    <td class="px-4 py-2 border">
                        {{ $d->nasabah->nama }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $d->jenisSampah->nama }}
                    </td>

                    <td class="px-4 py-2 border text-center">
                        {{ $d->berat }}
                    </td>

                    <td class="px-4 py-2 border text-green-600 font-semibold">
                        Rp {{ number_format($d->total, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-2 border text-center">
                        {{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}
                    </td>
                </tr>

                @php $grandTotal += $d->total; @endphp
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">
                        Tidak ada data transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>

            <tfoot>
                <tr class="bg-gray-100 font-bold">
                    <td colspan="4" class="px-4 py-3 border text-right">
                        TOTAL
                    </td>
                    <td class="px-4 py-3 border text-green-700">
                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                    </td>
                    <td class="border"></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- TTD -->
    <div class="mt-10 text-right print:block hidden">
        <p id="printTempatTanggal"></p>
        <br><br><br>
        <p class="font-semibold" id="printPimpinan"></p>
    </div>

</x-app-layout>


<!-- ================= SCRIPT ================= -->
<script>
function openForm() {
    document.getElementById('formPrint').classList.remove('hidden');
}

function closeForm() {
    document.getElementById('formPrint').classList.add('hidden');
}

function prosesPrint() {

    let alamat = document.getElementById('alamat').value;
    let jalan = document.getElementById('jalan').value;
    let nomor = document.getElementById('nomor').value;
    let tempat = document.getElementById('tempat').value;
    let tanggal = document.getElementById('tanggal').value;
    let pimpinan = document.getElementById('pimpinan').value;

    document.getElementById('printAlamat').innerText =
        alamat + ', ' + jalan + ' No.' + nomor;

    document.getElementById('printTempatTanggal').innerText =
        tempat + ', ' + new Date(tanggal).toLocaleDateString('id-ID');

    document.getElementById('printPimpinan').innerText =
        '(' + pimpinan + ')';

    let file = document.getElementById('logo').files[0];

    if (file) {
        let reader = new FileReader();

        reader.onload = function(e) {
            let img = document.getElementById('printLogo');
            img.src = e.target.result;
            img.classList.remove('hidden');

            setTimeout(() => {
                window.print();
            }, 400);
        }

        reader.readAsDataURL(file);

    } else {
        setTimeout(() => {
            window.print();
        }, 400);
    }

    closeForm();
}
</script>


<!-- ================= STYLE ================= -->
<style>

/* sembunyikan di web */
.print-header {
    display: none;
}

/* tampil saat print */
@media print {

    .print-header {
        display: flex !important;
    }

    .print\:hidden {
        display: none !important;
    }

    aside, header {
        display: none !important;
    }

    body {
        background: white !important;
        margin: 20px;
    }

    .shadow {
        box-shadow: none !important;
    }

    #printLogo {
        display: block !important;
    }
}
</style>