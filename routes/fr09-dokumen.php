<?php

/*
|--------------------------------------------------------------------------
| FR-09 Upload Dokumen Persyaratan - Salsabila
|--------------------------------------------------------------------------
| File ini di-load dari routes/web.php dengan:
|     require __DIR__.'/fr09-dokumen.php';
|
| Alur daftar beasiswa (4 langkah, dikirim bersamaan di langkah 4):
|   1 Isi formulir (Nabil) -> 2 Dokumen wajib (#25) -> 3 Lampiran prestasi (#26) -> 4 Tinjau & kirim (Nabil)
| Setelah dikirim: Dokumen yang Dikirim (#27), tampilan ala LMS + popup pratinjau.
|
| Nama route                          Method  URL
| pendaftaran.dokumen.dari-beasiswa   GET     /pendaftaran/beasiswa/{scholarship}/dokumen
| pendaftaran.dokumen.list            GET     /pendaftaran/dokumen
|
| PBI #25 Dokumen wajib
| pendaftaran.dokumen.index           GET     /pendaftaran/{pendaftaran}/dokumen
| pendaftaran.dokumen.store           POST    /pendaftaran/{pendaftaran}/dokumen
| pendaftaran.dokumen.show            GET     /pendaftaran/{pendaftaran}/dokumen/{dokumen}
| pendaftaran.dokumen.update          PUT     /pendaftaran/{pendaftaran}/dokumen/{dokumen}
| pendaftaran.dokumen.file            GET     /pendaftaran/{pendaftaran}/dokumen/{dokumen}/file
|
| PBI #26 Lampiran prestasi (opsional)
| pendaftaran.lampiran.index          GET     /pendaftaran/{pendaftaran}/lampiran
| pendaftaran.lampiran.store          POST    /pendaftaran/{pendaftaran}/lampiran
| pendaftaran.lampiran.destroy        DELETE  /pendaftaran/{pendaftaran}/lampiran/{lampiran}
| pendaftaran.lampiran.file           GET     /pendaftaran/{pendaftaran}/lampiran/{lampiran}/file
|
| PBI #27 Melihat & mengganti dokumen yang sudah dikirim
| pendaftaran.dokumen-terkirim.index  GET     /pendaftaran/{pendaftaran}/dokumen-terkirim
| pendaftaran.dokumen-terkirim.update PUT     /pendaftaran/{pendaftaran}/dokumen-terkirim/{dokumen}
| pendaftaran.dokumen.file            GET     (dipakai popup pratinjau, lihat di atas)
*/

use App\Http\Controllers\DokumenPendaftaranController;
use App\Http\Controllers\DokumenTerkirimController;
use App\Http\Controllers\LampiranPrestasiController;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->get('/pendaftaran/beasiswa/{scholarship}/dokumen', [DokumenPendaftaranController::class, 'dariBeasiswa'])
    ->name('pendaftaran.dokumen.dari-beasiswa');

Route::middleware('auth')->get('/pendaftaran/dokumen', function () {
    $pendaftaranList = Pendaftaran::with(['beasiswa.dokumenPersyaratan', 'dokumen'])
        ->where('user_id', auth()->id())
        ->latest('id')
        ->get();

    return view('dokumen-pendaftaran.list', compact('pendaftaranList'));
})->name('pendaftaran.dokumen.list');

// PBI #25 - Dokumen wajib
Route::middleware('auth')
    ->prefix('pendaftaran/{pendaftaran}/dokumen')
    ->name('pendaftaran.dokumen.')
    ->controller(DokumenPendaftaranController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{dokumen}', 'show')->name('show');
        Route::put('/{dokumen}', 'update')->name('update');
        Route::get('/{dokumen}/file', 'file')->name('file');
    });

// PBI #26 - Lampiran prestasi (opsional)
Route::middleware('auth')
    ->prefix('pendaftaran/{pendaftaran}/lampiran')
    ->name('pendaftaran.lampiran.')
    ->controller(LampiranPrestasiController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::delete('/{lampiran}', 'destroy')->name('destroy');
        Route::get('/{lampiran}/file', 'file')->name('file');
    });

// PBI #27 - Dokumen yang dikirim: lihat (popup) & ganti sebelum diverifikasi admin
Route::middleware('auth')
    ->prefix('pendaftaran/{pendaftaran}/dokumen-terkirim')
    ->name('pendaftaran.dokumen-terkirim.')
    ->controller(DokumenTerkirimController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/{dokumen}', 'update')->name('update');
    });
