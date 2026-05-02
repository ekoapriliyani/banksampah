<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $data = JenisSampah::all();
        return view('jenis_sampah.index', compact('data'));
    }

    public function create()
    {
        return view('jenis_sampah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric'
        ]);

        JenisSampah::create($request->all());

        return redirect()->route('jenis-sampah.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = JenisSampah::findOrFail($id);
        return view('jenis_sampah.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric'
        ]);

        $data = JenisSampah::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('jenis-sampah.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = JenisSampah::findOrFail($id);
        $data->delete();

        return redirect()->route('jenis-sampah.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}