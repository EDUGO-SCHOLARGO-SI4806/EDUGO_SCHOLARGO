<?php

namespace Database\Seeders;

use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ScholarshipApplicationSeeder extends Seeder
{
    /**
     * Mengisi data contoh pendaftar dan dokumen persyaratan untuk pengujian PBI #28–#30.
     */
    public function run(): void
    {
        $scholarships = Scholarship::with('requiredDocuments')->take(3)->get();
        if ($scholarships->isEmpty()) {
            return;
        }

        $sampleStudents = [
            [
                'name'          => 'Nadia Putri Pratama',
                'email'         => 'nadia.putri@mahasiswa.test',
                'nim'           => '102022400101',
                'ipk'           => 3.78,
                'semester'      => 5,
                'program_studi' => 'Sistem Informasi',
                'kampus'        => 'Telkom University',
                'status'        => ScholarshipApplication::STATUS_SUBMITTED,
            ],
            [
                'name'          => 'Rizky Ramadhan',
                'email'         => 'rizky.ramadhan@mahasiswa.test',
                'nim'           => '102022400102',
                'ipk'           => 3.55,
                'semester'      => 6,
                'program_studi' => 'Informatika',
                'kampus'        => 'Telkom University',
                'status'        => ScholarshipApplication::STATUS_VERIFIED,
            ],
            [
                'name'          => 'Aulia Salsabila',
                'email'         => 'aulia.salsabila@mahasiswa.test',
                'nim'           => '102022400103',
                'ipk'           => 3.40,
                'semester'      => 4,
                'program_studi' => 'Teknik Industri',
                'kampus'        => 'Telkom University',
                'status'        => ScholarshipApplication::STATUS_SUBMITTED,
            ],
            [
                'name'          => 'Bagas Mahendra',
                'email'         => 'bagas.mahendra@mahasiswa.test',
                'nim'           => '102022400104',
                'ipk'           => 3.91,
                'semester'      => 7,
                'program_studi' => 'Sistem Informasi',
                'kampus'        => 'Telkom University',
                'status'        => ScholarshipApplication::STATUS_PASSED,
            ],
        ];

        $createdStudents = [];
        foreach ($sampleStudents as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'password' => Hash::make('password'),
                    'role'     => User::ROLE_STUDENT,
                ]
            );

            StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nim'           => $data['nim'],
                    'ipk'           => $data['ipk'],
                    'semester'      => $data['semester'],
                    'program_studi' => $data['program_studi'],
                    'kampus'        => $data['kampus'],
                    'jenjang'       => 'S1',
                ]
            );

            $createdStudents[] = ['user' => $user, 'status' => $data['status']];
        }

        foreach ($scholarships as $sIdx => $scholarship) {
            foreach ($createdStudents as $uIdx => $entry) {
                $code = sprintf('REG-%03d-%03d', $scholarship->id, $entry['user']->id);

                $application = ScholarshipApplication::firstOrCreate(
                    [
                        'scholarship_id' => $scholarship->id,
                        'user_id'        => $entry['user']->id,
                    ],
                    [
                        'registration_code' => $code,
                        'status'            => $entry['status'],
                        'motivation'        => "Saya berkomitmen mengikuti program {$scholarship->name} dengan prestasi akademik yang konsisten.",
                        'submitted_at'      => now()->subDays($uIdx + $sIdx + 1),
                        'verified_at'       => in_array($entry['status'], [ScholarshipApplication::STATUS_VERIFIED, ScholarshipApplication::STATUS_PASSED], true)
                            ? now()->subDays($uIdx)
                            : null,
                    ]
                );

                if ($application->documents()->count() === 0) {
                    $docs = $scholarship->requiredDocuments;
                    if ($docs->isEmpty()) {
                        ApplicationDocument::create([
                            'scholarship_application_id' => $application->id,
                            'document_name'              => 'Transkrip Nilai Akademik',
                            'file_path'                  => 'applications/sample/transkrip.pdf',
                            'original_name'              => 'transkrip_' . $entry['user']->id . '.pdf',
                            'mime_type'                  => 'application/pdf',
                            'file_size'                  => 245760,
                            'verification_status'        => ApplicationDocument::VERIFICATION_PENDING,
                        ]);
                    } else {
                        foreach ($docs as $reqDoc) {
                            ApplicationDocument::create([
                                'scholarship_application_id' => $application->id,
                                'required_document_id'       => $reqDoc->id,
                                'document_name'              => $reqDoc->document_name,
                                'file_path'                  => 'applications/sample/' . str()->slug($reqDoc->document_name) . '.pdf',
                                'original_name'              => str()->slug($reqDoc->document_name) . '_' . $entry['user']->id . '.pdf',
                                'mime_type'                  => 'application/pdf',
                                'file_size'                  => 312000,
                                'verification_status'        => $entry['status'] === ScholarshipApplication::STATUS_PASSED
                                    ? ApplicationDocument::VERIFICATION_VALID
                                    : ApplicationDocument::VERIFICATION_PENDING,
                            ]);
                        }
                    }
                }
            }
        }
    }
}
