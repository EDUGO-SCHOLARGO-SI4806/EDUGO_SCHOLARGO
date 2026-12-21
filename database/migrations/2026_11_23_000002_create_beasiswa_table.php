<?php

/*
|--------------------------------------------------------------------------
| STUB - milik FR-04 Kelola Data Beasiswa (Ahmad Zidan Arifin)
|--------------------------------------------------------------------------
| Versi minimal supaya fitur FR-09 bisa jalan sendiri. Kalau tabel
| `beasiswa` sudah ada di repo kelompok, migration ini dilewati.
| Saat digabung ke repo kelompok, file ini boleh dihapus.
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('beasiswa')) {
            return;
        }

        Schema::create('beasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('penyelenggara');
            $table->string('jenjang', 30)->nullable();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_buka')->nullable();
            $table->date('tanggal_tutup')->nullable();
            $table->string('status', 20)->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beasiswa');
    }
};
