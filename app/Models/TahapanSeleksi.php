<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TahapanSeleksi extends Model
{
    use HasFactory;

    protected $table = 'tahapan_seleksis';

    protected $fillable = [
        'beasiswa_id', 'urutan', 'nama', 'tanggal_mulai', 'tanggal_selesai',
        'waktu_mulai', 'waktu_selesai', 'keterangan', 'deskripsi',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function beasiswa(): BelongsTo
    {
        return $this->belongsTo(Beasiswa::class)->withTrashed();
    }

    // "01", "02", ...
    public function getNomorAttribute(): string
    {
        return str_pad($this->urutan, 2, '0', STR_PAD_LEFT);
    }

    // "26 Desember 2026" | "19–23 Desember 2026" | "30 Desember – 2 Januari 2027"
    public function getTanggalLabelAttribute(): string
    {
        $mulai   = $this->tanggal_mulai->copy()->locale('id');
        $selesai = $this->tanggal_selesai?->copy()->locale('id');

        if (! $selesai || $selesai->isSameDay($mulai)) {
            return $mulai->translatedFormat('j F Y');
        }

        if ($mulai->isSameMonth($selesai)) {          // bulan & tahun sama
            return $mulai->format('j') . '–' . $selesai->translatedFormat('j F Y');
        }

        if ($mulai->isSameYear($selesai)) {
            return $mulai->translatedFormat('j F') . ' – ' . $selesai->translatedFormat('j F Y');
        }

        return $mulai->translatedFormat('j F Y') . ' – ' . $selesai->translatedFormat('j F Y');
    }

    // "09.00–11.00 WIB" | "15.00 WIB" | null
    public function getWaktuLabelAttribute(): ?string
    {
        if (! $this->waktu_mulai) {
            return null;
        }

        $jam = fn ($t) => str_replace(':', '.', substr($t, 0, 5));   // "09:00:00" -> "09.00"

        $label = $jam($this->waktu_mulai);
        if ($this->waktu_selesai) {
            $label .= '–' . $jam($this->waktu_selesai);
        }

        return $label . ' WIB';
    }

    // Baris jadwal lengkap: "26 Desember 2026 · 09.00–11.00 WIB"
    public function getJadwalLabelAttribute(): string
    {
        return collect([$this->tanggal_label, $this->waktu_label, $this->keterangan])
            ->filter()
            ->implode(' · ');
    }
}