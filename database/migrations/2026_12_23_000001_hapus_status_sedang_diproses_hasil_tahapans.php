<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Status hasil tahapan cukup tiga: Lolos, Tidak Lolos, Akan Datang.
// Data lama "sedang_diproses" dianggap belum ada hasil (Akan Datang).
return new class extends Migration
{
    public function up(): void
    {
        DB::table('hasil_tahapans')
            ->where('status', 'sedang_diproses')
            ->update(['status' => 'akan_datang']);
    }

    public function down(): void
    {
        // tidak bisa dikembalikan: tidak diketahui baris mana yang dulu "sedang_diproses"
    }
};
