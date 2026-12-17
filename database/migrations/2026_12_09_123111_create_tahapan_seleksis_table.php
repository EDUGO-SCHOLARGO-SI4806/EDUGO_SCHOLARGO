<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahapan_seleksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beasiswa_id')->constrained('beasiswas')->cascadeOnDelete();
            $table->unsignedTinyInteger('urutan');           // 1, 2, 3 ... (tampil sebagai 01, 02, ...)
            $table->string('nama');                          // "Seleksi Administrasi"
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();     // kosong = hanya satu hari
            $table->time('waktu_mulai')->nullable();         // kosong = tidak ada jam pasti
            $table->time('waktu_selesai')->nullable();
            $table->string('keterangan')->nullable();        // "Verifikasi daring", "Sesuai undangan"
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['beasiswa_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahapan_seleksis');
    }
};