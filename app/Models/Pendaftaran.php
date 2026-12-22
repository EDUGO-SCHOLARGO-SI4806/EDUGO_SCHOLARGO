<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'user_id', 'beasiswa_id', 'status', 'tanggal_pengajuan',
        'dibatalkan_pada', 'alasan_pembatalan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'dibatalkan_pada' => 'datetime',
    ];

    public const STATUS_MENUNGGU = 'menunggu_verifikasi';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'menunggu'],
        'dalam_seleksi' => ['Dalam Seleksi', 'seleksi'],
        'dibatalkan' => ['Dibatalkan', 'batal'],
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusClassAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'lain';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Beasiswa::class, 'beasiswa_id')->withTrashed();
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
            'status' => self::STATUS_DIBATALKAN,
            'dibatalkan_pada' => now(),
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
            'status' => self::STATUS_MENUNGGU,
            'tanggal_pengajuan' => now(),
            'dibatalkan_pada' => null,
            'alasan_pembatalan' => null,
        ])->save();

        return $pendaftaran;
    }
}
