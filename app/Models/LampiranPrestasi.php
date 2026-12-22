<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * FR-09 / PBI #26 - Lampiran prestasi (opsional) - Salsabila
 */
class LampiranPrestasi extends Model
{
    /** Batas jumlah lampiran per pendaftaran. */
    public const MAKS_PER_PENDAFTARAN = 5;

    protected $table = 'lampiran_prestasi';

    protected $fillable = [
        'pendaftaran_id',
        'judul',
        'keterangan',
        'nama_file_asli',
        'path',
        'mime_type',
        'ukuran',
    ];

    protected $casts = [
        'ukuran' => 'integer',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Fr09Pendaftaran::class, 'pendaftaran_id');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function jenisFile(): string
    {
        return $this->isPdf() ? 'PDF' : 'JPG';
    }

    /** Contoh: "850 KB" atau "1,25 MB". */
    public function ukuranTerbaca(): string
    {
        $byte = (int) $this->ukuran;

        if ($byte >= 1024 * 1024) {
            return number_format($byte / (1024 * 1024), 2, ',', '.').' MB';
        }

        return number_format(max(1, round($byte / 1024)), 0, ',', '.').' KB';
    }
}
