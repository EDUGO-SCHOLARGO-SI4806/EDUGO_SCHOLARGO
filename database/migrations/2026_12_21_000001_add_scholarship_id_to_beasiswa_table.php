<?php

/*
|--------------------------------------------------------------------------
| FR-09 Upload Dokumen Persyaratan - Salsabila
|--------------------------------------------------------------------------
| Menghubungkan data beasiswa FR-09 (tabel `beasiswa`) dengan beasiswa asli
| di tabel `scholarships`, supaya halaman upload dokumen tahu formulir
| pendaftaran mana yang sedang diisi mahasiswa.
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('beasiswa', 'scholarship_id')) {
            return;
        }

        Schema::table('beasiswa', function (Blueprint $table) {
            $table->unsignedBigInteger('scholarship_id')->nullable()->index()->after('id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('beasiswa', 'scholarship_id')) {
            Schema::table('beasiswa', function (Blueprint $table) {
                $table->dropIndex(['scholarship_id']);
                $table->dropColumn('scholarship_id');
            });
        }
    }
};
