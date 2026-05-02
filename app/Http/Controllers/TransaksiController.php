<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Nasabah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Tampilkan semua transaksi
     */
    public function index()
    {
        $data = Transaksi::with(['nasabah', 'jenisSampah', 'user'])
                    ->latest()
                    ->get();

        return view('transaksi.index', compact('data'));
    }

    /**
     * Form tambah transaksi
     */
    public function create()
    {
        $nasabah = Nasabah::all();
        $jenis = JenisSampah::all();

        return view('transaksi.create', compact('nasabah', 'jenis'));
    }

    /**
     * Simpan transaksi
     */
    public function store(Request $request)
    {
        $request->validate([
            'nasabah_id' => 'required|exists:nasabah,id',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'berat' => 'required|numeric|min:0.1'
        ]);

        // ambil data jenis sampah
        $jenis = JenisSampah::findOrFail($request->jenis_sampah_id);

        // hitung total
        $total = $request->berat * $jenis->harga;

        // 🔥 ambil user dari nasabah
        $nasabah = Nasabah::findOrFail($request->nasabah_id);

        Transaksi::create([
            'user_id' => $nasabah->user_id, // 🔥 INI YANG PALING PENTING
            'nasabah_id' => $request->nasabah_id,
            'jenis_sampah_id' => $request->jenis_sampah_id,
            'berat' => $request->berat,
            'total' => $total,
            'tanggal' => now(),
            'status' => 'approved' // opsional (kalau pakai status)
        ]);

        return redirect()->route('transaksi.index')
                         ->with('success', 'Transaksi berhasil disimpan');
    }

    /**
     * Hapus transaksi
     */
    public function destroy($id)
    {
        $data = Transaksi::findOrFail($id);
        $data->delete();

        return redirect()->route('transaksi.index')
                         ->with('success', 'Transaksi berhasil dihapus');
    }

    /**
     * Laporan transaksi
     */
    public function laporan()
    {
        $data = Transaksi::with(['nasabah', 'jenisSampah', 'user'])
                    ->latest()
                    ->get();

        return view('laporan.index', compact('data'));
    }
}