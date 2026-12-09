<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = ['user_id', 'beasiswa_id', 'status', 'tanggal_pengajuan'];

    protected $casts = ['tanggal_pengajuan' => 'date'];

    // status => [label, class warna]
    public const STATUS = [
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'menunggu'],
        'dalam_seleksi'       => ['Dalam Seleksi', 'seleksi'],
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? ucwords(str_replace('_', ' ', $this->status));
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
        return $this->belongsTo(Beasiswa::class)->withTrashed();
    }
}