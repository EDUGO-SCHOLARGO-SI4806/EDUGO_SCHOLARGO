<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Memindahkan status legacy 'revision' ke 'submitted' dan menghapusnya dari enum status.
     */
    public function up(): void
    {
        if (! Schema::hasTable('scholarship_applications')) {
            return;
        }

        DB::table('scholarship_applications')
            ->where('status', 'revision')
            ->update([
                'status'      => 'submitted',
                'verified_at' => null,
            ]);

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE scholarship_applications MODIFY COLUMN status ENUM('draft', 'submitted', 'verified', 'passed', 'failed') NOT NULL DEFAULT 'submitted'"
            );
        }
    }

    /**
     * Mengembalikan nilai 'revision' pada enum status (tanpa mengubah data yang sudah dinormalisasi).
     */
    public function down(): void
    {
        if (! Schema::hasTable('scholarship_applications')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE scholarship_applications MODIFY COLUMN status ENUM('draft', 'submitted', 'verified', 'revision', 'passed', 'failed') NOT NULL DEFAULT 'submitted'"
            );
        }
    }
};
