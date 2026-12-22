<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * STUB - model milik FR-04 (Zidan). Di repo kelompok pakai model punya Zidan,
 * cukup pastikan relasi dokumenPersyaratan() di bawah ini ada.
 */
class Fr09Beasiswa extends Model
{
    protected $table = 'beasiswa';

    protected $fillable = [
        'scholarship_id',
        'nama',
        'penyelenggara',
        'jenjang',
        'deskripsi',
        'tanggal_buka',
        'tanggal_tutup',
        'status',
    ];

    protected $casts = [
        'tanggal_buka' => 'date',
        'tanggal_tutup' => 'date',
    ];

    /** Jenis dokumen yang diwajibkan beasiswa ini (FR-05 / PBI-15). */
    public function dokumenPersyaratan(): HasMany
    {
        return $this->hasMany(DokumenPersyaratan::class, 'beasiswa_id')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Fr09Pendaftaran::class, 'beasiswa_id');
    }
}
