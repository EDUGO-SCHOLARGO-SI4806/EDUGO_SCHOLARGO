<?php

namespace Database\Seeders;

use App\Models\ApplicationDocument;
use App\Models\Beasiswa;
use App\Models\RegistrationPeriod;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BudiTestApplicantSeeder extends Seeder
{
    /**
     * Menyiapkan data uji coba idempoten untuk akun mahasiswa Budi Santoso (BS):
     * 1. Membuka periode pendaftaran minimal 1 program beasiswa aktif (mencakup hari ini).
     * 2. Membuat tepat 1 pendaftaran (submitted) + 3 dokumen di application_documents untuk Budi.
     */
    public function run(): void
    {
        $budi = User::where('email', 'budi@mahasiswa.test')->first()
            ?? User::where('role', User::ROLE_STUDENT)
                ->where('name', 'like', '%Budi%')
                ->first();

        if (! $budi) {
            $budi = User::create([
                'name'     => 'Budi Santoso',
                'email'    => 'budi@mahasiswa.test',
                'password' => Hash::make('password123'),
                'role'     => User::ROLE_STUDENT,
            ]);
        }

        $scholarship = Scholarship::find(2)
            ?? Scholarship::where('status', 'published')->orderBy('id')->first()
            ?? Scholarship::orderBy('id')->first();

        if (! $scholarship) {
            $this->command?->warn('Tidak ada data beasiswa di tabel scholarships. Seeder dilewati.');
            return;
        }

        $openDate = now()->subDays(7)->toDateString();
        $closeDate = now()->addDays(14)->toDateString();

        $scholarship->status = 'published';
        $scholarship->start_date = $scholarship->start_date ?? $openDate;
        if (! $scholarship->end_date || $scholarship->end_date->lt(today())) {
            $scholarship->end_date = $closeDate;
        }
        $scholarship->save();

        if ($beasiswa = Beasiswa::find($scholarship->id)) {
            $beasiswa->status = 'published';
            $beasiswa->tanggal_buka = $beasiswa->tanggal_buka ?? $openDate;
            if (! $beasiswa->tanggal_tutup || $beasiswa->tanggal_tutup->lt(today())) {
                $beasiswa->tanggal_tutup = $closeDate;
            }
            $beasiswa->saveQuietly();
        }

        RegistrationPeriod::updateOrCreate(
            ['scholarship_id' => $scholarship->id],
            [
                'open_date'   => $openDate,
                'close_date'  => $closeDate,
                'is_active'   => true,
                'description' => 'Periode pendaftaran terbuka untuk pengujian fitur Pendaftaranku dan PBI-31.',
            ]
        );

        $application = ScholarshipApplication::updateOrCreate(
            [
                'scholarship_id' => $scholarship->id,
                'user_id'        => $budi->id,
            ],
            [
                'registration_code' => 'SG-2026-BUDI-001',
                'status'            => ScholarshipApplication::STATUS_SUBMITTED,
                'motivation'        => 'Saya ingin mengembangkan kompetensi akademik dan berkontribusi melalui program beasiswa ini.',
                'submitted_at'      => now(),
            ]
        );

        $documents = [
            [
                'document_name'       => 'Kartu Tanda Mahasiswa',
                'original_name'       => 'KTM_Budi_Santoso.pdf',
                'file_path'           => 'applications/budi-sample/KTM_Budi_Santoso.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 215040,
                'verification_status' => ApplicationDocument::VERIFICATION_VALID,
                'verification_note'   => null,
                'is_valid'            => true,
                'validation_note'     => null,
                'verified_at'         => now(),
            ],
            [
                'document_name'       => 'Transkrip Nilai',
                'original_name'       => 'Transkrip_Budi_Santoso.pdf',
                'file_path'           => 'applications/budi-sample/Transkrip_Budi_Santoso.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 482304,
                'verification_status' => ApplicationDocument::VERIFICATION_PENDING,
                'verification_note'   => null,
                'is_valid'            => null,
                'validation_note'     => null,
                'verified_at'         => null,
            ],
            [
                'document_name'       => 'Surat Rekomendasi',
                'original_name'       => 'Surat_Rekomendasi_Budi.pdf',
                'file_path'           => 'applications/budi-sample/Surat_Rekomendasi_Budi.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 309248,
                'verification_status' => ApplicationDocument::VERIFICATION_PENDING,
                'verification_note'   => null,
                'is_valid'            => null,
                'validation_note'     => null,
                'verified_at'         => null,
            ],
        ];

        foreach ($documents as $doc) {
            ApplicationDocument::updateOrCreate(
                [
                    'scholarship_application_id' => $application->id,
                    'document_name'              => $doc['document_name'],
                ],
                $doc
            );
        }

        $this->command?->info("Seeder Budi selesai: {$budi->name} ({$budi->email}) terdaftar pada \"{$scholarship->name}\" (ID {$scholarship->id}) dengan 3 dokumen.");
    }
}
