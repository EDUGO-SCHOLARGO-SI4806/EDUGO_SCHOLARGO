<?php

/*
|--------------------------------------------------------------------------
| STUB - milik FR-08 Pendaftaran Beasiswa (Muhammad Nabil Hendrayitno)
|--------------------------------------------------------------------------
| Data pendaftaran mahasiswa ke sebuah beasiswa. FR-09 menempelkan
| dokumen ke pendaftaran ini. Kalau tabel sudah ada, migration dilewati.
|
| Status yang dipakai bersama tim:
|   draft         -> mahasiswa masih mengisi (dokumen bebas diunggah/diganti)
|   dikirim       -> sudah dikirim, menunggu verifikasi admin (dokumen terkunci)
|   perlu_revisi  -> admin minta revisi (dokumen yang belum valid boleh diganti)
|   diverifikasi  -> berkas sudah diverifikasi admin
|   lolos         -> hasil seleksi: lolos
|   tidak_lolos   -> hasil seleksi: tidak lolos
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pendaftaran')) {
            return;
        }

        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('beasiswa_id')->constrained('beasiswa')->cascadeOnDelete();
            $table->string('status', 20)->default('draft');
            $table->timestamp('tanggal_kirim')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'beasiswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
