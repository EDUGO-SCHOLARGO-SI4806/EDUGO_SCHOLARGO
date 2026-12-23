<?php

namespace Database\Seeders;

use App\Enums\OrganizerDocumentType;
use App\Models\Beasiswa;
use App\Models\OrganizerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Satu penyelenggara memegang satu beasiswa contoh, supaya pendaftarnya
 * bisa dilihat oleh pemiliknya masing-masing. Password semuanya: password
 *
 * Aman dijalankan berulang. Hanya beasiswa contoh dari BeasiswaSeeder yang
 * belum punya pemilik (atau semuanya masih dipegang akun demo "baru") yang diatur;
 * beasiswa buatan penyelenggara sendiri tidak disentuh.
 */
class PemilikBeasiswaSeeder extends Seeder
{
    private const PDF = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources <<>> /MediaBox [0 0 612 792] >>\nendobj\ntrailer\n<< /Size 4 /Root 1 0 R >>\n%%EOF\n";

    /** nama beasiswa => [awalan email, nama perwakilan] */
    private const PEMILIK = [
        'Beasiswa Global Leaders 2026' => ['global', 'Andi Wijaksana'],
        'Beasiswa Cendekia Nusantara' => ['cendekia', 'Ratna Dewi'],
        'Future Innovators Scholarship' => ['nusatech', 'Yusuf Hakim'],
        'Beasiswa Pendidikan Merdeka' => ['merdeka', 'Tari Oktaviani'],
        'Beasiswa Green Generation' => ['green', 'Galih Prasetyo'],
        'Beasiswa Talenta Digital' => ['digital', 'Nadia Puspita'],
    ];

    /** Lembaga pada beasiswa acak buatan BeasiswaFactory. */
    private const LEMBAGA_ACAK = [
        'Yayasan Bakti Negeri', 'Pelita Education', 'Garuda Scholar',
        'Harapan Bangsa Foundation', 'Inovasi Negeri',
    ];

    public function run(): void
    {
        $akunDemo = User::where('email', 'penyelenggara.baru@scholargo.test')->value('id');
        $bolehDiatur = fn (Beasiswa $b): bool => $b->user_id === null || (int) $b->user_id === (int) $akunDemo;

        foreach (self::PEMILIK as $namaBeasiswa => [$awalan, $nama]) {
            $beasiswa = Beasiswa::where('nama', $namaBeasiswa)->first();
            if ($beasiswa && $bolehDiatur($beasiswa)) {
                $this->pasangkan($beasiswa, $awalan, $nama);
            }
        }

        $nomor = 1;
        Beasiswa::whereIn('penyelenggara', self::LEMBAGA_ACAK)->orderBy('id')->get()
            ->filter(fn (Beasiswa $b): bool => preg_match('/ \d{3}$/', $b->nama) === 1 && $bolehDiatur($b))
            ->each(function (Beasiswa $beasiswa) use (&$nomor): void {
                while (Beasiswa::withTrashed()->whereHas('user', fn ($q) => $q->where('email', "mitra{$nomor}@penyelenggara.test"))->exists()) {
                    $nomor++;
                }
                $this->pasangkan($beasiswa, "mitra{$nomor}", "Perwakilan Mitra {$nomor}");
            });
    }

    private function pasangkan(Beasiswa $beasiswa, string $awalan, string $nama): void
    {
        $user = User::updateOrCreate(
            ['email' => "{$awalan}@penyelenggara.test"],
            ['name' => $nama, 'password' => 'password', 'role' => User::ROLE_ORGANIZER],
        );

        $profile = OrganizerProfile::updateOrCreate(['user_id' => $user->id], [
            'institution_name' => $beasiswa->penyelenggara,
            'representative_name' => $nama,
            'verification_status' => OrganizerProfile::STATUS_APPROVED,
            'submitted_at' => now(),
            'reviewed_at' => now(),
        ]);

        if (! $profile->documents()->exists()) {
            foreach (OrganizerDocumentType::cases() as $type) {
                $path = config('scholargo.documents_directory')."/demo-{$awalan}-{$type->value}.pdf";
                Storage::disk('local')->put($path, self::PDF);
                $profile->documents()->create([
                    'type' => $type->value,
                    'original_name' => "{$type->value}.pdf",
                    'path' => $path,
                    'mime_type' => 'application/pdf',
                    'size_bytes' => strlen(self::PDF),
                ]);
            }
        }

        // Tabel scholarships ikut tersinkron lewat event di model Beasiswa.
        $beasiswa->user_id = $user->id;
        $beasiswa->save();
    }
}
