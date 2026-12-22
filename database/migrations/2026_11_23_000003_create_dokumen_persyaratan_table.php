<?php

/*
|--------------------------------------------------------------------------
| STUB - milik FR-05 Kelola Persyaratan Beasiswa (Andika Gilang Ramadan)
|--------------------------------------------------------------------------
| Daftar jenis dokumen wajib per beasiswa (PBI-15). FR-09 membaca tabel
| ini untuk menampilkan dokumen apa saja yang harus diunggah mahasiswa.
| Kalau tabel sudah ada di repo kelompok, migration ini dilewati.
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('dokumen_persyaratan')) {
            return;
        }

        Schema::create('dokumen_persyaratan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beasiswa_id')->constrained('beasiswa')->cascadeOnDelete();
            $table->string('nama_dokumen');
            $table->string('keterangan')->nullable();
            $table->boolean('wajib')->default(true);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_persyaratan');
    }
};
