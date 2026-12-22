<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel utama sudah dibuat oleh migrasi 2026_12_04.
        if (Schema::hasTable('scholarship_applications')) {
            Schema::table('scholarship_applications', function (Blueprint $table) {
                if (! Schema::hasColumn('scholarship_applications', 'applicant_data')) {
                    $table->json('applicant_data')->nullable();
                }

                if (! Schema::hasIndex('scholarship_applications', ['user_id', 'scholarship_id'], 'unique')) {
                    $table->unique(['user_id', 'scholarship_id']);
                }
            });

            return;
        }

        Schema::create('scholarship_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scholarship_id')->constrained()->cascadeOnDelete();
            $table->json('applicant_data');
            // PBI-23 can use this state when draft management is implemented.
            $table->string('status')->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'scholarship_id']);
        });
    }

    public function down(): void
    {
        // Tabel dimiliki migrasi 2026_12_04 dan dihapus saat migrasi itu di-rollback.
        if (! Schema::hasTable('scholarship_applications')) {
            return;
        }

        Schema::table('scholarship_applications', function (Blueprint $table) {
            if (Schema::hasIndex('scholarship_applications', ['user_id', 'scholarship_id'], 'unique')) {
                $table->dropUnique(['user_id', 'scholarship_id']);
            }

            if (Schema::hasColumn('scholarship_applications', 'applicant_data')) {
                $table->dropColumn('applicant_data');
            }
        });
    }
};
