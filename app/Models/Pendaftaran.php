<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    use HasFactory;

    public const STATUS_DRAFT        = 'draft';
    public const STATUS_DIKIRIM      = 'dikirim';
    public const STATUS_PERLU_REVISI = 'perlu_revisi';
    public const STATUS_DIVERIFIKASI = 'diverifikasi';
    public const STATUS_LOLOS        = 'lolos';
    public const STATUS_TIDAK_LOLOS  = 'tidak_lolos';
    public const STATUS_MENUNGGU     = 'menunggu_verifikasi';
    public const STATUS_DIBATALKAN   = 'dibatalkan';

    public const LABEL_STATUS = [
        self::STATUS_DRAFT        => 'Draft',
        self::STATUS_DIKIRIM      => 'Menunggu Verifikasi',
        self::STATUS_PERLU_REVISI => 'Perlu Revisi',
        self::STATUS_DIVERIFIKASI => 'Diverifikasi',
        self::STATUS_LOLOS        => 'Lolos',
        self::STATUS_TIDAK_LOLOS  => 'Tidak Lolos',
    ];

    public const STATUS = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'menunggu'],
        'dalam_seleksi'       => ['Dalam Seleksi', 'seleksi'],
        'dibatalkan'          => ['Dibatalkan', 'batal'],
    ];

    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id',
        'beasiswa_id',
        'status',
        'tanggal_kirim',
        'tanggal_pengajuan',
        'dibatalkan_pada',
        'alasan_pembatalan',
    ];

    protected $casts = [
        'tanggal_kirim'     => 'datetime',
        'tanggal_pengajuan' => 'date',
        'dibatalkan_pada'   => 'datetime',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusClassAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'lain';
    }

    public function labelStatus(): string
    {
        return self::LABEL_STATUS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Fr09Beasiswa::class, 'beasiswa_id');
    }

    public function hasilTahapan(): HasMany
    {
        return $this->hasMany(HasilTahapan::class);
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function sudahDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    public function batalkan(?string $alasan = null): void
    {
        $alasan = trim((string) $alasan);

        $this->update([
            'status'            => self::STATUS_DIBATALKAN,
            'dibatalkan_pada'   => now(),
            'alasan_pembatalan' => $alasan === '' ? null : $alasan,
        ]);
    }

    public function scopeAntreanVerifikasi($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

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

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPendaftaran::class);
    }

    public function lampiranPrestasi(): HasMany
    {
        return $this->hasMany(LampiranPrestasi::class)->orderBy('id');
    }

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

    public function dokumenWajibLengkap(): bool
    {
        return $this->jumlahDokumenWajibTerunggah() >= $this->jumlahDokumenWajib();
    }
}
