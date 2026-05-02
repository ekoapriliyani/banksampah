<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Transaksi; // ⬅️ TAMBAHKAN INI
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    /**
     * Tampilkan semua data nasabah + saldo
     */
    public function index()
    {
        $nasabah = Nasabah::all();

        // 🔥 HITUNG SALDO OTOMATIS
        foreach ($nasabah as $n) {
            $n->saldo = Transaksi::where('nasabah_id', $n->id)->sum('total');
        }

        return view('nasabah.index', compact('nasabah'));
    }

    /**
     * Tampilkan form tambah nasabah
     */
    public function create()
    {
        return view('nasabah.create');
    }

    /**
     * Simpan data nasabah
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'nullable'
        ]);

        Nasabah::create($request->all());

        return redirect()->route('nasabah.index')
                         ->with('success', 'Data nasabah berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit
     */
    public function edit($id)
    {
        $nasabah = Nasabah::findOrFail($id);
        return view('nasabah.edit', compact('nasabah'));
    }

    /**
     * Update data nasabah
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'nullable'
        ]);

        $nasabah = Nasabah::findOrFail($id);
        $nasabah->update($request->all());

        return redirect()->route('nasabah.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $nasabah = Nasabah::findOrFail($id);
        $nasabah->delete();

        return redirect()->route('nasabah.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}