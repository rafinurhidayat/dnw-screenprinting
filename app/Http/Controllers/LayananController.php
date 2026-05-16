<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Tampilkan Semua Layanan
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $layanans = Layanan::all();

        return view('layanan.index', compact('layanans'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Layanan
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('layanan.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Data Layanan
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'nama_layanan' => 'required',
            'harga' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image'

        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                              ->store('layanan', 'public');
        }

        Layanan::create([

            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar

        ]);

        return redirect('/layanan')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Layanan Backend
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        $layanan = Layanan::findOrFail($id);

        return view('layanan.show', compact('layanan'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Layanan
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $layanan = Layanan::findOrFail($id);

        return view('layanan.edit', compact('layanan'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Data Layanan
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $layanan = Layanan::findOrFail($id);

        $gambar = $layanan->gambar;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                              ->store('layanan', 'public');
        }

        $layanan->update([

            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar

        ]);

        return redirect('/layanan')
            ->with('success', 'Data berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Data Layanan
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $layanan = Layanan::findOrFail($id);

        $layanan->delete();

        return redirect('/layanan')
            ->with('success', 'Data berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Layanan Frontend
    |--------------------------------------------------------------------------
    */

    public function detail(string $id)
    {
        $layanan = Layanan::findOrFail($id);

        return view('detail-layanan', compact('layanan'));
    }
}