<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PBI-31: Menambahkan kolom verifikasi ke tabel dokumen pendaftaran.
     */
    public function up(): void
    {
        if (!Schema::hasTable('application_documents')) {
            return;
        }

        Schema::table('application_documents', function (Blueprint $table) {
            if (!Schema::hasColumn('application_documents', 'is_valid')) {
                $table->boolean('is_valid')->nullable();
            }
            if (!Schema::hasColumn('application_documents', 'validation_note')) {
                $table->text('validation_note')->nullable();
            }
            if (!Schema::hasColumn('application_documents', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable();
            }
            if (!Schema::hasColumn('application_documents', 'verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }
        });
    }

    /**
     * Rollback kolom verifikasi.
     */
    public function down(): void
    {
        if (!Schema::hasTable('application_documents')) {
            return;
        }

        $columns = array_values(array_filter(
            ['is_valid', 'validation_note', 'verified_by', 'verified_at'],
            fn (string $column): bool => Schema::hasColumn('application_documents', $column)
        ));

        if ($columns === []) {
            return;
        }

        Schema::table('application_documents', function (Blueprint $table) use ($columns) {
            $table->dropColumn($columns);
        });
    }
};
