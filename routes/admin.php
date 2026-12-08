<?php

use App\Http\Controllers\Admin\AccountController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Admin
|--------------------------------------------------------------------------
| Dimuat dari routes/web.php (require __DIR__.'/admin.php';)
*/

Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // PBI-04 dan PBI-05: daftar (dengan cari dan filter) dan detail akun
        Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
        Route::get('/accounts/{user}', [AccountController::class, 'show'])->name('accounts.show');

        // PBI-06: verifikasi akun penyelenggara
        Route::get('/documents/{document}', [AccountController::class, 'document'])->name('documents.show');
        Route::post('/accounts/{user}/approve', [AccountController::class, 'approve'])->name('accounts.approve');
        Route::post('/accounts/{user}/reject', [AccountController::class, 'reject'])->name('accounts.reject');
        Route::post('/accounts/{user}/revoke', [AccountController::class, 'revoke'])->name('accounts.revoke');

        // PBI-05 + PBI-06: setujui banyak akun sekaligus dari hasil filter
        Route::post('/accounts-bulk/approve', [AccountController::class, 'bulkApprove'])->name('accounts.bulk-approve');
    });