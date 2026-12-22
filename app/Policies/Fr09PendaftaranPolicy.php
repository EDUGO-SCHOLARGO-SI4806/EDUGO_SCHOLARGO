<?php

namespace App\Policies;

use App\Models\Fr09Pendaftaran;
use App\Models\User;

/**
 * Hak akses dokumen pendaftaran FR-09 (otomatis terdaftar lewat policy
 * discovery Laravel karena namanya {Model}Policy).
 */
class Fr09PendaftaranPolicy
{
    /**
     * Melihat pendaftaran & file dokumennya:
     * pemilik pendaftaran, admin, atau super admin.
     */
    public function view(User $user, Fr09Pendaftaran $pendaftaran): bool
    {
        return $this->pemilik($user, $pendaftaran) || $user->isAdmin();
    }

    /**
     * FR-09: mengunggah / mengganti dokumen persyaratan.
     * Hanya mahasiswa pemilik pendaftaran.
     */
    public function kelolaDokumen(User $user, Fr09Pendaftaran $pendaftaran): bool
    {
        return $user->isMahasiswa() && $this->pemilik($user, $pendaftaran);
    }

    private function pemilik(User $user, Fr09Pendaftaran $pendaftaran): bool
    {
        return (int) $pendaftaran->user_id === (int) $user->id;
    }
}
