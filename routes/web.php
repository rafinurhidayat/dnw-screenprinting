<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\GaleriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    $layanans = \App\Models\Layanan::latest()->get();

    $galeris = \App\Models\Galeri::latest()->get();

    return view('home', compact(
        'layanans',
        'galeris'
    ));

});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $totalLayanan = \App\Models\Layanan::count();

    $totalPesanan = \App\Models\Pesanan::count();

    $pending = \App\Models\Pesanan::where(
        'status',
        'pending'
    )->count();

    $selesai = \App\Models\Pesanan::where(
        'status',
        'selesai'
    )->count();

    return view('dashboard', compact(
        'totalLayanan',
        'totalPesanan',
        'pending',
        'selesai'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');
/*
|--------------------------------------------------------------------------
| Route Setelah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | CRUD Layanan
    |--------------------------------------------------------------------------
    */

    Route::resource('layanan', LayananController::class);

    /*
    |--------------------------------------------------------------------------
    | CRUD Pesanan
    |--------------------------------------------------------------------------
    */

    Route::resource('pesanan', PesananController::class);

    Route::resource('galeri', GaleriController::class);

    Route::get('/pesanan-pdf', [PesananController::class, 'exportPdf']);

    Route::get('/detail-layanan/{id}', [LayananController::class, 'detail']);

    Route::get('/riwayat-pesanan', [PesananController::class, 'riwayat']);

    Route::get('/riwayat-pesanan', [PesananController::class, 'riwayat'])->middleware('auth');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';