<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom catatan dan waktu perubahan status seleksi (PBI-33).
     */
    public function up(): void
    {
        if (! Schema::hasTable('scholarship_applications')) {
            return;
        }

        Schema::table('scholarship_applications', function (Blueprint $table) {
            if (! Schema::hasColumn('scholarship_applications', 'status_note')) {
                $table->text('status_note')->nullable()->after('reviewer_note');
            }

            if (! Schema::hasColumn('scholarship_applications', 'status_changed_at')) {
                $table->timestamp('status_changed_at')->nullable()->after('verified_at');
            }
        });
    }

    /**
     * Menghapus kolom status_note dan status_changed_at.
     */
    public function down(): void
    {
        if (! Schema::hasTable('scholarship_applications')) {
            return;
        }

        $columns = array_values(array_filter(
            ['status_note', 'status_changed_at'],
            fn (string $column): bool => Schema::hasColumn('scholarship_applications', $column)
        ));

        if ($columns !== []) {
            Schema::table('scholarship_applications', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
