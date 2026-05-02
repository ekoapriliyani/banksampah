<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class UserController extends Controller
{
    // =========================
    // DASHBOARD USER
    // =========================
    public function dashboard()
    {
        $user = auth()->user();

        // 🔥 PROTEKSI ROLE
        if ($user->role !== 'user') {
            abort(403);
        }

        // 🔥 CEK PROFIL NASABAH
        $nasabah = $user->nasabah;

        $profilBelumLengkap = false;

        if (!$nasabah || !$nasabah->alamat || !$nasabah->no_hp) {
            $profilBelumLengkap = true;
        }

        // ambil transaksi user
        $transaksi = Transaksi::with('jenisSampah')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // hitung saldo
        $saldo = $transaksi
            ->where('status', 'approved') // 🔥 biar valid
            ->sum('total');

        return view('user.dashboard', compact(
            'transaksi',
            'saldo',
            'profilBelumLengkap'
        ));
    }

    // =========================
    // RIWAYAT TRANSAKSI USER
    // =========================
    public function transaksi(Request $request)
    {
        $user = auth()->user();

        // 🔥 PROTEKSI ROLE
        if ($user->role !== 'user') {
            abort(403);
        }

        $query = Transaksi::with('jenisSampah')
            ->where('user_id', $user->id);

        // 🔥 FILTER TANGGAL
        if ($request->dari) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }

        if ($request->sampai) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        $transaksi = $query->latest()->get();

        return view('user.transaksi', compact('transaksi'));
    }
}