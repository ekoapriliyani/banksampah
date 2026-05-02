<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Transaksi;
use App\Models\Penjemputan; // 🔥 TAMBAH
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ======================
        // DATA UTAMA
        // ======================
        $totalNasabah = Nasabah::count();
        $totalTransaksi = Transaksi::count();
        $totalSaldo = Transaksi::sum('total');

        // ======================
        // 🔥 NOTIF PENJEMPUTAN
        // ======================
        $notifPenjemputan = Penjemputan::where('status', 'pending')->count();

        // ambil 5 penjemputan terbaru
        $penjemputanBaru = Penjemputan::with('user')
            ->latest()
            ->take(5)
            ->get();

        // ======================
        // 🔥 TRANSAKSI TERBARU
        // ======================
        $transaksiTerbaru = Transaksi::with('nasabah')
            ->latest()
            ->take(5)
            ->get();

        // ======================
        // CHART
        // ======================
        $chart = Transaksi::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('dashboard', compact(
            'totalNasabah',
            'totalTransaksi',
            'totalSaldo',
            'chart',
            'notifPenjemputan',   // 🔥 kirim ke view
            'penjemputanBaru',   // 🔥 kirim ke view
            'transaksiTerbaru'
        ));
    }
}