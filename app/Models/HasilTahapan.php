<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilTahapan extends Model
{
    use HasFactory;

    protected $table = 'hasil_tahapans';

    protected $fillable = ['pendaftaran_id', 'tahapan_seleksi_id', 'status', 'catatan'];

    // status => [label badge, class warna]
    public const STATUS = [
        'lolos'           => ['Lolos', 'lolos'],
        'tidak_lolos'     => ['Tidak Lolos', 'gagal'],
        'sedang_diproses' => ['Sedang Diproses', 'proses'],
        'akan_datang'     => ['Akan Datang', 'datang'],
    ];

    // Dipakai di view, termasuk untuk tahapan yang belum punya baris hasil (null)
    public static function tampilan(?string $status): array
    {
        return self::STATUS[$status ?? 'akan_datang'] ?? self::STATUS['akan_datang'];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function tahapanSeleksi(): BelongsTo
    {
        return $this->belongsTo(TahapanSeleksi::class);
    }
}
