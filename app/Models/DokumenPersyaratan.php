<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * STUB - model milik FR-05 (Andika): jenis dokumen wajib per beasiswa.
 */
class DokumenPersyaratan extends Model
{
    protected $table = 'dokumen_persyaratan';

    protected $fillable = [
        'beasiswa_id',
        'nama_dokumen',
        'keterangan',
        'wajib',
        'urutan',
    ];

    protected $casts = [
        'wajib' => 'boolean',
        'urutan' => 'integer',
    ];

    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Fr09Beasiswa::class);
    }
}
