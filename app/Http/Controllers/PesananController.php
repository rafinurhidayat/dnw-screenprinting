<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Tampilkan Semua Pesanan (Admin)
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $pesanans = Pesanan::with('user', 'layanan')
                            ->latest()
                            ->get();

        return view(
            'pesanan.index',
            compact('pesanans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat Pesanan Customer
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        // Cek login customer
        if (!auth()->check()) {

            return redirect('/login')
                ->with(
                    'error',
                    'Silahkan login terlebih dahulu'
                );
        }

        // Ambil pesanan sesuai user login
        $pesanans = Pesanan::with('layanan')

                            ->where(
                                'user_id',
                                auth()->id()
                            )

                            ->latest()

                            ->get();

        return view(
            'riwayat-pesanan',
            compact('pesanans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Export PDF Pesanan
    |--------------------------------------------------------------------------
    */

    public function exportPdf()
    {
        $pesanans = Pesanan::with('user', 'layanan')
                            ->latest()
                            ->get();

        $pdf = Pdf::loadView(
            'pesanan.pdf',
            compact('pesanans')
        );

        return $pdf->download(
            'laporan-pesanan.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Pesanan
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $layanans = Layanan::all();

        return view(
            'pesanan.create',
            compact('layanans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Pesanan
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'layanan_id' => 'required',

            'jumlah' => 'required',

            'ukuran' => 'required',

            'desain' => 'nullable|image',

            'catatan' => 'nullable',

            'status' => 'required'

        ]);

        $desain = null;

        // Upload desain
        if ($request->hasFile('desain')) {

            $desain = $request->file('desain')
                              ->store(
                                  'desain',
                                  'public'
                              );
        }

        // Simpan pesanan
        Pesanan::create([

            'user_id' => auth()->user()->id,

            'layanan_id' => $request->layanan_id,

            'jumlah' => $request->jumlah,

            'ukuran' => $request->ukuran,

            'desain' => $desain,

            'catatan' => $request->catatan,

            'status' => $request->status

        ]);

        return redirect('/pesanan')
            ->with(
                'success',
                'Pesanan berhasil ditambahkan'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Pesanan
    |--------------------------------------------------------------------------
    */

    public function show(string $id)
    {
        //
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Pesanan
    |--------------------------------------------------------------------------
    */

    public function edit(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $layanans = Layanan::all();

        return view(
            'pesanan.edit',
            compact(
                'pesanan',
                'layanans'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Pesanan
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        string $id
    )
    {
        $pesanan = Pesanan::findOrFail($id);

        // Upload desain baru jika ada
        $desain = $pesanan->desain;

        if ($request->hasFile('desain')) {

            $desain = $request->file('desain')
                              ->store(
                                  'desain',
                                  'public'
                              );
        }

        // Update data pesanan
        $pesanan->update([

            'layanan_id' => $request->layanan_id,

            'jumlah' => $request->jumlah,

            'ukuran' => $request->ukuran,

            'desain' => $desain,

            'catatan' => $request->catatan,

            'status' => $request->status

        ]);

        return redirect('/pesanan')
            ->with(
                'success',
                'Pesanan berhasil diupdate'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Pesanan
    |--------------------------------------------------------------------------
    */

    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->delete();

        return redirect('/pesanan')
            ->with(
                'success',
                'Pesanan berhasil dihapus'
            );
    }
}