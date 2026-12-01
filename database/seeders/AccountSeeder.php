<?php

namespace Database\Seeders;

use App\Enums\OrganizerDocumentType;
use App\Models\OrganizerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data dummy untuk testing Manajemen Akun Admin (FR-02).
 * Jalankan: php artisan db:seed --class=AccountSeeder
 * Aman dijalankan berulang (berdasarkan email). Password semua akun: password
 *
 * Akun penyelenggara (beserta profil dan dokumennya) dibuat oleh
 * OrganizerDemoSeeder milik FR-01 (Salsabila), jadi dipanggil dari sini.
 */
class AccountSeeder extends Seeder
{
    private const PDF = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources <<>> /MediaBox [0 0 612 792] >>\nendobj\ntrailer\n<< /Size 4 /Root 1 0 R >>\n%%EOF\n";

    public function run(): void
    {
        $accounts = [
            ['Admin Satu', 'admin1@scholargo.test', User::ROLE_ADMIN],
            ['Admin Dua', 'admin2@scholargo.test', User::ROLE_ADMIN],

            ['Budi Santoso', 'budi@mahasiswa.test', User::ROLE_STUDENT],
            ['Citra Lestari', 'citra@mahasiswa.test', User::ROLE_STUDENT],
            ['Dimas Pratama', 'dimas@mahasiswa.test', User::ROLE_STUDENT],
            ['Eka Putri', 'eka@mahasiswa.test', User::ROLE_STUDENT],
            ['Fajar Nugroho', 'fajar@mahasiswa.test', User::ROLE_STUDENT],
            ['Gita Anggraini', 'gita@mahasiswa.test', User::ROLE_STUDENT],
            ['Hendra Wijaya', 'hendra@mahasiswa.test', User::ROLE_STUDENT],
            ['Indah Permata', 'indah@mahasiswa.test', User::ROLE_STUDENT],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            User::firstOrNew(['email' => $email])->forceFill([
                'name' => $name,
                'password' => 'password',
                'email_verified_at' => now(),
                'role' => $role,
            ])->save();
        }

        $this->call(OrganizerDemoSeeder::class);

        $this->seedPendingOrganizers();
    }

    /**
     * Penyelenggara tambahan berstatus Menunggu (dokumen lengkap),
     * dipakai untuk demo "setujui beberapa akun sekaligus".
     */
    private function seedPendingOrganizers(): void
    {
        $organizers = [
            ['maya', 'Maya Kusuma', 'Yayasan Mitra Ilmu'],
            ['bayu', 'Bayu Santoso', 'Lembaga Harapan Bangsa'],
            ['lina', 'Lina Marlina', 'Foundation Cahaya Ilmu'],
        ];

        foreach ($organizers as [$slug, $name, $institution]) {
            $user = User::updateOrCreate(
                ['email' => "{$slug}@penyelenggara.test"],
                ['name' => $name, 'password' => 'password', 'role' => User::ROLE_ORGANIZER],
            );

            $profile = OrganizerProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'institution_name' => $institution,
                    'representative_name' => $name,
                    'verification_status' => OrganizerProfile::STATUS_PENDING,
                    'submitted_at' => now(),
                ],
            );

            if ($profile->documents()->exists()) {
                continue;
            }

            foreach (OrganizerDocumentType::cases() as $type) {
                $path = config('scholargo.documents_directory')."/demo-{$slug}-{$type->value}.pdf";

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
    }
}