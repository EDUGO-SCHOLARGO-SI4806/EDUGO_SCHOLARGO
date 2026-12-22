<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// PBI 36: mahasiswa bisa membatalkan pendaftaran yang belum diverifikasi.
// Kolom status sudah string, jadi status 'dibatalkan' tidak butuh ALTER ENUM.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->timestamp('dibatalkan_pada')->nullable()->after('tanggal_pengajuan');
            $table->text('alasan_pembatalan')->nullable()->after('dibatalkan_pada');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['dibatalkan_pada', 'alasan_pembatalan']);
        });
    }
};
