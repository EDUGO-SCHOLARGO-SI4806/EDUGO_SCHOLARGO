<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganizerDocumentController;
use App\Http\Middleware\EnsureUserIsOrganizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileDocumentController;
use App\Http\Controllers\Admin\ApplicationVerificationController;
use App\Http\Controllers\Admin\ScholarshipController;
use App\Http\Controllers\Admin\JadwalSeleksiController;
use App\Http\Controllers\ApplicantManagementController;
use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\ScholarshipRequirementController;
use App\Http\Controllers\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Student\ScholarshipDetailController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\Student\BookmarkController;
use App\Http\Controllers\Student\ScholarshipApplicationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - ScholarGO
|--------------------------------------------------------------------------
*/

// Beranda: Jika sudah login ➔ arahkan sesuai peran, jika belum ➔ ke halaman login
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === User::ROLE_STUDENT) {
            return redirect()->route('beasiswa.index');
        }
        if ($user->isAdmin()) {
            return redirect()->route('admin.accounts.index');
        }
        if ($user->isOrganizer()) {
            return redirect()->route('admin.scholarships.index');
        }
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Autentikasi Pengguna (Login, Register, Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| FR-01 - Pengumpulan Bukti Legalitas Penyelenggara (Sprint 1 - Salsabila)
|--------------------------------------------------------------------------
| PBI-01 unggah dokumen | PBI-02 validasi | PBI-03 status & unggah ulang
*/
Route::prefix('organizer')
    ->name('organizer.')
    ->middleware(['auth', EnsureUserIsOrganizer::class])
    ->group(function () {
        Route::get('/documents', [OrganizerDocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/upload', [OrganizerDocumentController::class, 'create'])->name('documents.create');
        Route::get('/documents/receipt', [OrganizerDocumentController::class, 'receipt'])->name('documents.receipt');
        Route::post('/documents/upload', [OrganizerDocumentController::class, 'store'])->name('documents.store');
        Route::put('/documents/resubmit', [OrganizerDocumentController::class, 'resubmit'])->name('documents.resubmit');
        Route::get('/documents/{document}/download', [OrganizerDocumentController::class, 'download'])->name('documents.download');
    });

/*
|--------------------------------------------------------------------------
| Login Pintas Dev untuk Demo (Environment "local")
|--------------------------------------------------------------------------
| Memudahkan demo langsung 4 status penyelenggara tanpa ketik password
*/
if (app()->environment('local')) {
    Route::get('/dev/login/{state}', function (Request $request, string $state) {
        $user = User::where('email', "penyelenggara.{$state}@scholargo.test")->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('organizer.documents.index');
    })->whereIn('state', ['baru', 'menunggu', 'ditolak', 'disetujui'])->name('dev.login');
}


// PBI-07, 08, 09: Profil Mahasiswa (wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/documents', [ProfileDocumentController::class, 'index'])->name('profile.documents');
    Route::post('/profile/documents', [ProfileDocumentController::class, 'store'])->name('profile.documents.store');
    Route::get('/profile/documents/{document}/download', [ProfileDocumentController::class, 'download'])->name('profile.documents.download');
    Route::delete('/profile/documents/{document}', [ProfileDocumentController::class, 'destroy'])->name('profile.documents.destroy');

    // Pendaftaranku (Daftar Pendaftaran Saya - Mahasiswa)
    Route::get('/pendaftaranku', [StudentApplicationController::class, 'index'])->name('student.applications.index');
    Route::get('/pendaftaranku/{application}', [StudentApplicationController::class, 'show'])->name('student.applications.show');
    // PBI-37: Notifikasi mahasiswa
    Route::get('/notifikasi', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::post('/notifikasi/{id}', [\App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');
});
// Rute Penyelenggara Beasiswa (Katalog Beasiswa & Persyaratan)
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureUserIsOrganizer::class])->group(function () {
    // Rute Tempat Sampah & Pemulihan (Harus di atas Route::resource agar tidak tertimpa {scholarship})
    Route::get('scholarships/trashed', [ScholarshipController::class, 'trashed'])->name('scholarships.trashed');
    Route::post('scholarships/{id}/restore', [ScholarshipController::class, 'restore'])->name('scholarships.restore');
    Route::delete('scholarships/{id}/force-delete', [ScholarshipController::class, 'forceDelete'])->name('scholarships.forceDelete');

    Route::resource('scholarships', ScholarshipController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

    // PBI 35 (penyelenggara): jadwal tahapan seleksi dan hasil tiap tahapan per pendaftar
    Route::get('jadwal-seleksi/{beasiswa}', [JadwalSeleksiController::class, 'index'])->name('jadwal-seleksi.index');
    Route::post('jadwal-seleksi/{beasiswa}', [JadwalSeleksiController::class, 'store'])->name('jadwal-seleksi.store');
    Route::put('jadwal-seleksi/{beasiswa}/{tahapan}', [JadwalSeleksiController::class, 'update'])->name('jadwal-seleksi.update');
    Route::delete('jadwal-seleksi/{beasiswa}/{tahapan}', [JadwalSeleksiController::class, 'destroy'])->name('jadwal-seleksi.destroy');
    Route::put('applicants/{application}/hasil-tahapan', [JadwalSeleksiController::class, 'simpanHasil'])->name('hasil-tahapan.simpan');
});

// Kelola Persyaratan Beasiswa
Route::prefix('admin')->middleware(['auth', EnsureUserIsOrganizer::class])->group(function () {
    Route::get('/requirements', [ScholarshipRequirementController::class, 'index'])->name('requirements.index');
    Route::get('/requirements/{id}/edit', [ScholarshipRequirementController::class, 'edit'])->name('requirements.edit');
    Route::put('/requirements/{id}', [ScholarshipRequirementController::class, 'update'])->name('requirements.update');

    // Menentukan Daftar Dokumen Wajib per Beasiswa
    Route::get('/requirements/{id}/documents', [ScholarshipRequirementController::class, 'documents'])->name('requirements.documents');
    Route::post('/requirements/{id}/documents', [ScholarshipRequirementController::class, 'storeDocument'])->name('requirements.documents.store');
    Route::patch('/requirements/{id}/documents/{docId}/toggle', [ScholarshipRequirementController::class, 'toggleDocumentMandatory'])->name('requirements.documents.toggle');
    Route::delete('/requirements/{id}/documents/{docId}', [ScholarshipRequirementController::class, 'destroyDocument'])->name('requirements.documents.destroy');

    // Mengatur Periode dan Batas Waktu Pendaftaran
    Route::get('/requirements/{id}/period', [ScholarshipRequirementController::class, 'period'])->name('requirements.period');
    Route::put('/requirements/{id}/period', [ScholarshipRequirementController::class, 'updatePeriod'])->name('requirements.period.update');
    Route::patch('/requirements/{id}/period/toggle', [ScholarshipRequirementController::class, 'togglePeriod'])->name('requirements.period.toggle');

    // Kelola Data Pendaftar & Dokumen (FR-10 / PBI-28, PBI-29, PBI-30, PBI-31, PBI-33)
    Route::get('/applicants', [ApplicantManagementController::class, 'index'])->name('applicants.index');
    Route::get('/applicants/{application}', [ApplicantManagementController::class, 'show'])->name('applicants.show');
    Route::get('/applicants/{id}/documents/{docId}/preview', [ApplicantManagementController::class, 'previewDocument'])->name('applicants.documents.preview');
    Route::get('/applicants/{id}/documents/{docId}/download', [ApplicantManagementController::class, 'downloadDocument'])->name('applicants.documents.download');
    Route::patch('/documents/{document}/verify', [ApplicationVerificationController::class, 'verifyDocument'])->name('admin.documents.verify');
    Route::get('/documents/{document}/preview', [ApplicationVerificationController::class, 'previewDocument'])->name('admin.documents.preview');
    Route::patch('/applications/{application}/status', [ApplicationVerificationController::class, 'updateStatus'])->name('admin.applications.status');
});

// Student
Route::middleware('auth')->prefix('mahasiswa')->name('student.')->group(function () {
    Route::get('/applications/drafts', [ScholarshipApplicationController::class, 'drafts'])->name('applications.drafts.index');
    Route::get('/scholarships/{scholarship}/apply/receipt', [ScholarshipApplicationController::class, 'receipt'])->name('applications.receipt');
    Route::get('/scholarships/{scholarship}/apply', [ScholarshipApplicationController::class, 'create'])->name('applications.create');
    Route::post('/scholarships/{scholarship}/apply/draft', [ScholarshipApplicationController::class, 'saveDraft'])->name('applications.drafts.store');
    Route::post('/scholarships/{scholarship}/apply/review', [ScholarshipApplicationController::class, 'review'])->name('applications.review');
    Route::get('/scholarships/{scholarship}/apply/review', [ScholarshipApplicationController::class, 'confirm'])->name('applications.confirm');
    Route::post('/scholarships/{scholarship}/apply/submit', [ScholarshipApplicationController::class, 'submit'])->name('applications.submit');
});

Route::middleware('auth')->prefix('mahasiswa')->name('student.')->group(function () {
    Route::get('/bookmark', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/beasiswa/{beasiswa}/bookmark', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::delete('/beasiswa/{beasiswa}/bookmark', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');
});

Route::get('/scholarships/{scholarship}', [ScholarshipDetailController::class, 'show'])
    ->name('student.scholarships.show');

// Tampilan Publik Persyaratan Mahasiswa (Mockup Gambar 26)
Route::get('/scholarships/{id}/persyaratan', [ScholarshipRequirementController::class, 'show'])->name('scholarships.requirements');

Route::get('/beasiswa', [BeasiswaController::class, 'index'])->name('beasiswa.index');
Route::get('/beasiswa/{beasiswa}', [BeasiswaController::class, 'show'])->name('beasiswa.show');

// PBI #34 & #35: Pendaftaranku (mahasiswa, wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show')->whereNumber('pendaftaran');
    // PBI 36: batalkan pendaftaran (hanya yang belum diverifikasi)
    Route::patch('/pendaftaran/{pendaftaran}/batal', [PendaftaranController::class, 'batalkan'])->name('pendaftaran.batal');
});

require __DIR__.'/fr09-dokumen.php';
// PBI-40: Dashboard ringkasan aktivitas beasiswa (Mahasiswa)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('student.dashboard');

require __DIR__.'/admin.php';
