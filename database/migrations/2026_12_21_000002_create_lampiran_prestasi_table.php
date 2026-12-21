<?php

/*
|--------------------------------------------------------------------------
| FR-09 / PBI #26 - Lampiran Prestasi (opsional) - Salsabila
|--------------------------------------------------------------------------
| Lampiran pendukung di luar dokumen wajib, misalnya sertifikat lomba,
| sertifikat organisasi, atau penghargaan. Satu pendaftaran boleh punya
| beberapa lampiran (maksimal diatur di LampiranPrestasi::MAKS_PER_PENDAFTARAN).
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran_prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->string('keterangan', 255)->nullable();
            $table->string('nama_file_asli');
            $table->string('path');
            $table->string('mime_type', 100);
            $table->unsignedInteger('ukuran'); // dalam byte
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran_prestasi');
    }
};
