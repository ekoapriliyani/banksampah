<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjemputan;
use App\Models\Transaksi;
use App\Models\JenisSampah;
use App\Models\Nasabah;

class PenjemputanController extends Controller
{
    // ======================
    // USER: LIST DATA
    // ======================
    public function index()
    {
        $data = Penjemputan::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.penjemputan.index', compact('data'));
    }

    // ======================
    // USER: FORM CREATE
    // ======================
    public function create()
    {
        $jenis = JenisSampah::all();
        return view('user.penjemputan.create', compact('jenis'));
    }

    // ======================
    // USER: SIMPAN DATA
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string',
            'tanggal' => 'required|date',
            'jenis_sampah' => 'required|string',
            'perkiraan_berat' => 'nullable|numeric',
            'latitude' => 'nullable',
            'longitude' => 'nullable',
        ]);

        Penjemputan::create([
            'user_id' => auth()->id(),
            'alamat' => $request->alamat,
            'tanggal' => $request->tanggal,
            'jenis_sampah' => strtolower($request->jenis_sampah),
            'perkiraan_berat' => $request->perkiraan_berat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 'pending'
        ]);

        return redirect()->route('user.penjemputan')
            ->with('success', 'Permintaan penjemputan berhasil dikirim');
    }

    // ======================
    // ADMIN: LIST DATA + NOTIF
    // ======================
    public function adminIndex()
    {
        $data = Penjemputan::with('user')->latest()->get();

        // 🔥 NOTIF PENDING
        $pending = Penjemputan::where('status', 'pending')->count();

        return view('penjemputan.index', compact('data', 'pending'));
    }

    // ======================
    // ADMIN: UPDATE STATUS + AUTO TRANSAKSI
    // ======================
    public function updateStatus($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,proses,selesai'
        ]);

        $data = Penjemputan::findOrFail($id);

        $data->status = $request->status;
        $data->save();

        if ($request->status === 'selesai') {

            // 🔥 CEK DUPLIKAT
            if (Transaksi::where('penjemputan_id', $data->id)->exists()) {
                return back()->with('error', 'Transaksi sudah dibuat!');
            }

            // 🔥 AMBIL NASABAH
            $nasabah = Nasabah::where('user_id', $data->user_id)->first();

            if (!$nasabah) {
                return back()->with('error', 'Nasabah belum ada!');
            }

            // 🔥 JENIS SAMPAH
            $jenis = JenisSampah::whereRaw('LOWER(nama) = ?', [
                strtolower($data->jenis_sampah)
            ])->first();

            if (!$jenis) {
                return back()->with('error', 'Jenis sampah tidak ditemukan!');
            }

            // 🔥 VALIDASI BERAT
            if (!$data->perkiraan_berat || $data->perkiraan_berat <= 0) {
                return back()->with('error', 'Berat belum diisi!');
            }

            $total = $data->perkiraan_berat * $jenis->harga;

            Transaksi::create([
                'user_id' => $data->user_id,
                'nasabah_id' => $nasabah->id,
                'jenis_sampah_id' => $jenis->id,
                'penjemputan_id' => $data->id,
                'berat' => $data->perkiraan_berat,
                'total' => $total,
                'tanggal' => now(),
                'status' => 'approved'
            ]);
        }

        return back()->with('success', 'Status berhasil diupdate');
    }

    // ======================
    // 🔥 DELETE
    // ======================
    public function destroy($id)
    {
        $data = Penjemputan::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}