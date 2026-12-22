<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom user_id pada tabel beasiswas dan scholarships
     * agar setiap penyelenggara hanya mengelola beasiswa, persyaratan, dan pendaftar miliknya.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('beasiswas', 'user_id')) {
            Schema::table('beasiswas', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('scholarships', 'user_id')) {
            Schema::table('scholarships', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });
        }

        // Backfill kepemilikan untuk data existing berdasarkan kecocokan nama penyelenggara
        $organizers = DB::table('users')
            ->where('role', 'penyelenggara')
            ->pluck('id', 'name');

        foreach ($organizers as $name => $userId) {
            DB::table('beasiswas')
                ->whereNull('user_id')
                ->where('penyelenggara', $name)
                ->update(['user_id' => $userId]);

            DB::table('scholarships')
                ->whereNull('user_id')
                ->where('organizer', $name)
                ->update(['user_id' => $userId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('scholarships', 'user_id')) {
            Schema::table('scholarships', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        if (Schema::hasColumn('beasiswas', 'user_id')) {
            Schema::table('beasiswas', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};
