<?php

namespace App\Policies;

use App\Models\Pendaftaran;
use App\Models\User;

/**
 * Hak akses terkait pendaftaran (otomatis terdaftar lewat policy discovery
 * Laravel karena namanya {Model}Policy).
 *
 * Kalau Nabil (FR-08) juga punya PendaftaranPolicy, cukup salin dua method
 * di bawah ke policy miliknya.
 */
class PendaftaranPolicy
{
    /**
     * Melihat pendaftaran & file dokumennya:
     * pemilik pendaftaran, admin, atau super admin.
     */
    public function view(User $user, Pendaftaran $pendaftaran): bool
    {
        return $this->pemilik($user, $pendaftaran) || $user->isAdmin();
    }

    /**
     * FR-09: mengunggah / mengganti dokumen persyaratan.
     * Hanya mahasiswa pemilik pendaftaran.
     */
    public function kelolaDokumen(User $user, Pendaftaran $pendaftaran): bool
    {
        return $user->isMahasiswa() && $this->pemilik($user, $pendaftaran);
    }

    private function pemilik(User $user, Pendaftaran $pendaftaran): bool
    {
        return (int) $pendaftaran->user_id === (int) $user->id;
    }
}
