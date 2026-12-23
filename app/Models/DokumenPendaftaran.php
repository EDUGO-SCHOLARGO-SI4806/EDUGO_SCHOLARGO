<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * FR-09 Upload Dokumen Persyaratan - Salsabila
 *
 * Satu baris = satu file yang diunggah mahasiswa untuk satu jenis dokumen
 * persyaratan pada satu pendaftaran.
 */
class DokumenPendaftaran extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_VALID = 'valid';

    public const STATUS_TIDAK_VALID = 'tidak_valid';

    public const LABEL_STATUS_VERIFIKASI = [
        self::STATUS_MENUNGGU => 'Menunggu verifikasi',
        self::STATUS_VALID => 'Valid',
        self::STATUS_TIDAK_VALID => 'Perlu diperbaiki',
    ];

    protected $table = 'dokumen_pendaftaran';

    protected $fillable = [
        'pendaftaran_id',
        'dokumen_persyaratan_id',
        'nama_file_asli',
        'path',
        'mime_type',
        'ukuran',
        'versi',
        'status_verifikasi',
        'catatan_verifikasi',
        'diunggah_pada',
    ];

    protected $casts = [
        'ukuran' => 'integer',
        'versi' => 'integer',
        'diunggah_pada' => 'datetime',
    ];

    protected $attributes = [
        'versi' => 1,
        'status_verifikasi' => self::STATUS_MENUNGGU,
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Fr09Pendaftaran::class, 'pendaftaran_id');
    }

    public function persyaratan(): BelongsTo
    {
        return $this->belongsTo(DokumenPersyaratan::class, 'dokumen_persyaratan_id');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isGambar(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function jenisFile(): string
    {
        return $this->isPdf() ? 'PDF' : 'JPG';
    }

    public function labelStatusVerifikasi(): string
    {
        return self::LABEL_STATUS_VERIFIKASI[$this->status_verifikasi] ?? ucfirst((string) $this->status_verifikasi);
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

    /**
     * Kapan dokumen boleh diganti?
     * - Pendaftaran masih draft (PBI #25, halaman Dokumen Wajib) -> semua dokumen boleh diganti.
     * - Pendaftaran sudah dikirim (PBI #27, halaman Dokumen yang Dikirim)
     *   -> boleh diganti selama admin BELUM memeriksa dokumen itu (status masih "menunggu").
     * - Selain itu (sudah diperiksa / pendaftaran sudah diproses admin) -> terkunci.
     */
    public function bisaDiganti(): bool
    {
        return match ($this->pendaftaran->status) {
            Fr09Pendaftaran::STATUS_DRAFT => true,
            Fr09Pendaftaran::STATUS_DIKIRIM => $this->status_verifikasi === self::STATUS_MENUNGGU,
            default => false,
        };
    }

    /** Alasan dokumen terkunci, untuk ditampilkan ke mahasiswa. */
    public function alasanTerkunci(): string
    {
        return match (true) {
            $this->status_verifikasi === self::STATUS_VALID => 'Dokumen ini sudah diverifikasi admin (valid), jadi tidak bisa diganti lagi.',
            $this->status_verifikasi === self::STATUS_TIDAK_VALID => 'Dokumen ini sudah diperiksa admin, jadi tidak bisa diganti lagi. Lihat catatan admin.',
            default => 'Pendaftaran sudah diproses admin, jadi dokumen tidak bisa diganti lagi.',
        };
    }
}
