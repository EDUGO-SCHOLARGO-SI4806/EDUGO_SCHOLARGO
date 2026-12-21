<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // PBI #36

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'user_id', 'beasiswa_id', 'status', 'tanggal_pengajuan',
        'dibatalkan_pada', 'alasan_pembatalan', // PBI 36
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'dibatalkan_pada'   => 'datetime', // PBI 36
    ];

    public const STATUS_MENUNGGU   = 'menunggu_verifikasi';
    public const STATUS_DIBATALKAN = 'dibatalkan'; // PBI 36

    // status => [label, class warna]
    public const STATUS = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'menunggu'],
        'dalam_seleksi'       => ['Dalam Seleksi', 'seleksi'],
        'dibatalkan'          => ['Dibatalkan', 'batal'], // PBI 36
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? ucwords(str_replace('_', ' ', $this->status));
    }

    public function getStatusClassAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'lain';
    }
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * STUB - model milik FR-08 (Nabil). Bagian yang ditandai "FR-09" adalah
 * tambahan dari Salsabila dan perlu ikut dipindahkan ke model Pendaftaran
 * punya Nabil saat digabung ke repo kelompok.
 */
class Pendaftaran extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_DIKIRIM = 'dikirim';

    public const STATUS_PERLU_REVISI = 'perlu_revisi';

    public const STATUS_DIVERIFIKASI = 'diverifikasi';

    public const STATUS_LOLOS = 'lolos';

    public const STATUS_TIDAK_LOLOS = 'tidak_lolos';

    public const LABEL_STATUS = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_DIKIRIM => 'Menunggu Verifikasi',
        self::STATUS_PERLU_REVISI => 'Perlu Revisi',
        self::STATUS_DIVERIFIKASI => 'Diverifikasi',
        self::STATUS_LOLOS => 'Lolos',
        self::STATUS_TIDAK_LOLOS => 'Tidak Lolos',
    ];

    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id',
        'beasiswa_id',
        'status',
        'tanggal_kirim',
    ];

    protected $casts = [
        'tanggal_kirim' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Beasiswa::class)->withTrashed();
    }

    // PBI 36: buat hasil tiap tahapan seleksi pendaftaran
    public function hasilTahapan(): HasMany
    {
        return $this->hasMany(HasilTahapan::class);
    }

    // PBI 36: cuma pendaftaran yang belum diverifikasi yang boleh dibatalkan
    public function bisaDibatalkan(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function sudahDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    // PBI 36: tandai pendaftaran sebagai dibatalkan (data tetap disimpan, tidak dihapus)
    public function batalkan(?string $alasan = null): void
    {
        $alasan = trim((string) $alasan);

        $this->update([
            'status'            => self::STATUS_DIBATALKAN,
            'dibatalkan_pada'   => now(),
            'alasan_pembatalan' => $alasan === '' ? null : $alasan,
        ]);
    }

    // PBI 36: antrean verifikasi cuma berisi pendaftaran yang masih menunggu,
    // jadi pendaftaran yang dibatalkan otomatis tidak ikut masuk
    public function scopeAntreanVerifikasi($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    // PBI 36: daftar (ulang) ke beasiswa. Karena ada unique (user_id, beasiswa_id),
    // pendaftaran yang dibatalkan dipakai lagi dan statusnya direset ke menunggu verifikasi.
    // Pengecekan periode buka tetap dilakukan di alur pendaftaran yang memanggil method ini.
    public static function ajukan(int $userId, int $beasiswaId): self
    {
        $pendaftaran = static::firstOrNew(['user_id' => $userId, 'beasiswa_id' => $beasiswaId]);

        if ($pendaftaran->exists && ! $pendaftaran->sudahDibatalkan()) {
            throw new \DomainException('Kamu sudah terdaftar di beasiswa ini.');
        }

        $pendaftaran->fill([
            'status'            => self::STATUS_MENUNGGU,
            'tanggal_pengajuan' => now(),
            'dibatalkan_pada'   => null,
            'alasan_pembatalan' => null,
        ])->save();

        return $pendaftaran;
    }
}
        return $this->belongsTo(Fr09Beasiswa::class);
    }

    public function labelStatus(): string
    {
        return self::LABEL_STATUS[$this->status] ?? ucfirst((string) $this->status);
    }

    /* ------------------------------------------------------------------
     | FR-09 Upload Dokumen Persyaratan (Salsabila)
     * ------------------------------------------------------------------ */

    /** Dokumen-dokumen yang sudah diunggah untuk pendaftaran ini. */
    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPendaftaran::class);
    }

    /** PBI #26: lampiran prestasi opsional. */
    public function lampiranPrestasi(): HasMany
    {
        return $this->hasMany(LampiranPrestasi::class)->orderBy('id');
    }

    /**
     * Mahasiswa boleh mengunggah dokumen selama pendaftaran masih draft,
     * atau ketika admin meminta revisi berkas.
     */
    public function bisaUnggahDokumen(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_PERLU_REVISI], true);
    }

    public function jumlahDokumenWajib(): int
    {
        return $this->beasiswa->dokumenPersyaratan
            ->where('wajib', true)
            ->count();
    }

    public function jumlahDokumenWajibTerunggah(): int
    {
        $idWajib = $this->beasiswa->dokumenPersyaratan
            ->where('wajib', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return $this->dokumen
            ->filter(fn (DokumenPendaftaran $dokumen) => in_array((int) $dokumen->dokumen_persyaratan_id, $idWajib, true))
            ->count();
    }

    /**
     * Dipakai juga oleh FR-08 (Nabil) sebelum formulir dikirim:
     * pendaftaran hanya boleh dikirim kalau semua dokumen wajib sudah ada.
     */
    public function dokumenWajibLengkap(): bool
    {
        return $this->jumlahDokumenWajibTerunggah() >= $this->jumlahDokumenWajib();
    }
}
