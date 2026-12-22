<?php

namespace Database\Seeders;

use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class Pbi31SampleApplicantSeeder extends Seeder
{
    /**
     * Membuat tepat 1 data pendaftar dummy (Nadia Putri Ramadhani) beserta 4 dokumen
     * untuk pengujian UI dan alur verifikasi PBI-31 secara idempoten.
     */
    public function run(): void
    {
        $scholarship = Scholarship::where('status', 'published')->orderBy('id')->first()
            ?? Scholarship::orderBy('id')->first();

        if (! $scholarship) {
            $this->command?->warn('Tidak ada data beasiswa di tabel scholarships. Seeder dilewati.');
            return;
        }

        $student = User::updateOrCreate(
            ['email' => 'nadia.ramadhani@student.ui.ac.id'],
            [
                'name'     => 'Nadia Putri Ramadhani',
                'password' => Hash::make('password123'),
                'role'     => User::ROLE_STUDENT,
            ]
        );

        StudentProfile::updateOrCreate(
            ['user_id' => $student->id],
            [
                'kampus'        => 'Universitas Indonesia',
                'jenjang'       => 'S1',
                'program_studi' => 'Teknik Informatika',
                'nim'           => '2206012345',
                'ipk'           => 3.85,
                'semester'      => 5,
            ]
        );

        $application = ScholarshipApplication::updateOrCreate(
            [
                'scholarship_id' => $scholarship->id,
                'user_id'        => $student->id,
            ],
            [
                'registration_code' => 'SG-2026-PBI31-001',
                'status'            => ScholarshipApplication::STATUS_SUBMITTED,
                'motivation'        => 'Saya ingin berkontribusi di bidang rekayasa perangkat lunak dan riset teknologi pendidikan.',
                'submitted_at'      => now(),
            ]
        );

        $documents = [
            [
                'document_name'       => 'Kartu Tanda Mahasiswa',
                'original_name'       => 'KTM_Nadia.pdf',
                'file_path'           => 'applications/pbi31-sample/KTM_Nadia.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 245760,
                'verification_status' => ApplicationDocument::VERIFICATION_VALID,
                'verification_note'   => null,
                'is_valid'            => true,
                'validation_note'     => null,
                'verified_at'         => now(),
            ],
            [
                'document_name'       => 'Transkrip Nilai',
                'original_name'       => 'Transkrip_Sem5.pdf',
                'file_path'           => 'applications/pbi31-sample/Transkrip_Sem5.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 512000,
                'verification_status' => ApplicationDocument::VERIFICATION_PENDING,
                'verification_note'   => null,
                'is_valid'            => null,
                'validation_note'     => null,
                'verified_at'         => null,
            ],
            [
                'document_name'       => 'Surat Rekomendasi',
                'original_name'       => 'Rekomendasi.pdf',
                'file_path'           => 'applications/pbi31-sample/Rekomendasi.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 327680,
                'verification_status' => ApplicationDocument::VERIFICATION_PENDING,
                'verification_note'   => null,
                'is_valid'            => null,
                'validation_note'     => null,
                'verified_at'         => null,
            ],
            [
                'document_name'       => 'Esai Motivasi',
                'original_name'       => 'Esai_Nadia.pdf',
                'file_path'           => 'applications/pbi31-sample/Esai_Nadia.pdf',
                'mime_type'           => 'application/pdf',
                'file_size'           => 196608,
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

        $this->command?->info("Seeder PBI-31 selesai: {$student->name} terdaftar pada \"{$scholarship->name}\" dengan 4 dokumen.");
    }
}
