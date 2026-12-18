<?php

/*
|--------------------------------------------------------------------------
| FR-09 Upload Dokumen Persyaratan - Salsabila
|--------------------------------------------------------------------------
| File ini di-load dari routes/web.php dengan:
|     require __DIR__.'/fr09-dokumen.php';
|
| Nama route                      Method  URL
| pendaftaran.dokumen.index       GET     /pendaftaran/{pendaftaran}/dokumen
| pendaftaran.dokumen.store       POST    /pendaftaran/{pendaftaran}/dokumen
| pendaftaran.dokumen.show        GET     /pendaftaran/{pendaftaran}/dokumen/{dokumen}
| pendaftaran.dokumen.update      PUT     /pendaftaran/{pendaftaran}/dokumen/{dokumen}
| pendaftaran.dokumen.file        GET     /pendaftaran/{pendaftaran}/dokumen/{dokumen}/file
*/

use App\Http\Controllers\DokumenPendaftaranController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/pendaftaran/dokumen', function () {
    $pendaftaranList = \App\Models\Pendaftaran::with(['beasiswa.dokumenPersyaratan', 'dokumen'])
        ->where('user_id', auth()->id())
        ->latest('id')
        ->get();

    return view('dokumen-pendaftaran.list', compact('pendaftaranList'));
})->name('pendaftaran.dokumen.list');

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
