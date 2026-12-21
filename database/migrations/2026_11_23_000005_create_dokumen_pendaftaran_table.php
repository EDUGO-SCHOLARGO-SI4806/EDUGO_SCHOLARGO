<?php

/*
|--------------------------------------------------------------------------
| FR-09 Upload Dokumen Persyaratan - Salsabila (102022400342)
|--------------------------------------------------------------------------
| Menyimpan dokumen yang diunggah mahasiswa untuk setiap jenis dokumen
| persyaratan pada sebuah pendaftaran.
|
| - Satu pendaftaran hanya punya SATU file per jenis dokumen (unique).
|   Kalau diganti (PBI-28), barisnya di-update dan `versi` bertambah.
| - Kolom status_verifikasi & catatan_verifikasi nanti diisi oleh fitur
|   FR-11 Verifikasi (Zidan). Nilai: menunggu | valid | tidak_valid
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->foreignId('dokumen_persyaratan_id')->constrained('dokumen_persyaratan')->cascadeOnDelete();
            $table->string('nama_file_asli');
            $table->string('path');
            $table->string('mime_type', 100);
            $table->unsignedInteger('ukuran'); // dalam byte
            $table->unsignedSmallInteger('versi')->default(1);
            $table->string('status_verifikasi', 20)->default('menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('diunggah_pada')->nullable();
            $table->timestamps();

            $table->unique(['pendaftaran_id', 'dokumen_persyaratan_id'], 'dokumen_pendaftaran_unik_per_jenis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pendaftaran');
    }
};
