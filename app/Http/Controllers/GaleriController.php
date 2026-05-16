<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Tampilkan Semua Data Galeri
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $galeris = Galeri::latest()->get();

        return view('galeri.index', compact('galeris'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Galeri
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('galeri.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Data Galeri
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'required|image',
            'deskripsi' => 'nullable'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                              ->store('galeri', 'public');
        }

        Galeri::create([

    'judul' => $request->judul,

    'gambar' => $gambar,

    'kategori' => $request->kategori

]);

        return redirect('/galeri')
            ->with('success', 'Galeri berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Galeri
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        //
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Galeri
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('galeri.edit', compact('galeri'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Data Galeri
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'nullable|image',
            'deskripsi' => 'nullable'
        ]);

        $galeri = Galeri::findOrFail($id);

        $gambar = $galeri->gambar;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                              ->store('galeri', 'public');
        }

       $galeri->update([
       'judul' => $request->judul,
       'gambar' => $gambar
    ]);

        return redirect('/galeri')
            ->with('success', 'Galeri berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Data Galeri
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        $galeri->delete();

        return redirect('/galeri')
            ->with('success', 'Galeri berhasil dihapus');
    }
}