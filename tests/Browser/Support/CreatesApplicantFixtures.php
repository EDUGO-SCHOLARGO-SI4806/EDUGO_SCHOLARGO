<?php

namespace Tests\Browser\Support;

use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait CreatesApplicantFixtures
{
    /**
     * Membuat data uji terisolasi (penyelenggara, mahasiswa, beasiswa, pendaftaran, dan dokumen)
     * untuk pengujian Laravel Dusk PBI #28 dan #29.
     */
    protected function createApplicantFixture(bool $withOtherOrganizer = false): array
    {
        $organizer = User::create([
            'name'     => 'Dusk Penyelenggara',
            'email'    => 'dusk.penyelenggara.' . uniqid() . '@test.local',
            'password' => Hash::make('password'),
            'role'     => User::ROLE_ORGANIZER,
        ]);

        $student = User::create([
            'name'     => 'Dusk Mahasiswa Uji',
            'email'    => 'dusk.mahasiswa.' . uniqid() . '@test.local',
            'password' => Hash::make('password'),
            'role'     => User::ROLE_STUDENT,
        ]);

        StudentProfile::create([
            'user_id'       => $student->id,
            'nim'           => '102022499999',
            'ipk'           => 3.88,
            'semester'      => 6,
            'program_studi' => 'Sistem Informasi',
            'kampus'        => 'Telkom University',
        ]);

        $draftStudent = User::create([
            'name'     => 'Dusk Mahasiswa Draft',
            'email'    => 'dusk.draft.' . uniqid() . '@test.local',
            'password' => Hash::make('password'),
            'role'     => User::ROLE_STUDENT,
        ]);

        $scholarship = Scholarship::create([
            'user_id'   => $organizer->id,
            'name'      => 'Beasiswa Dusk Test ' . uniqid(),
            'organizer' => 'Yayasan Dusk',
            'level'     => 'S1',
            'status'    => 'published',
        ]);

        $application = ScholarshipApplication::create([
            'scholarship_id' => $scholarship->id,
            'user_id'        => $student->id,
            'status'         => ScholarshipApplication::STATUS_SUBMITTED,
            'submitted_at'   => now(),
        ]);

        $draftApplication = ScholarshipApplication::create([
            'scholarship_id' => $scholarship->id,
            'user_id'        => $draftStudent->id,
            'status'         => ScholarshipApplication::STATUS_DRAFT,
            'submitted_at'   => null,
        ]);

        ApplicationDocument::create([
            'scholarship_application_id' => $application->id,
            'document_name'              => 'Transkrip Nilai Dusk',
            'file_path'                  => 'applications/dusk/transkrip.pdf',
            'original_name'              => 'transkrip_dusk.pdf',
            'verification_status'        => ApplicationDocument::VERIFICATION_PENDING,
        ]);

        ApplicationDocument::create([
            'scholarship_application_id' => $application->id,
            'document_name'              => 'KTM Aktif Dusk',
            'file_path'                  => 'applications/dusk/ktm.pdf',
            'original_name'              => 'ktm_dusk.pdf',
            'verification_status'        => ApplicationDocument::VERIFICATION_VALID,
        ]);

        $otherOrganizer = null;
        $otherScholarship = null;
        $otherApplication = null;

        if ($withOtherOrganizer) {
            $otherOrganizer = User::create([
                'name'     => 'Dusk Penyelenggara Lain',
                'email'    => 'dusk.other.' . uniqid() . '@test.local',
                'password' => Hash::make('password'),
                'role'     => User::ROLE_ORGANIZER,
            ]);

            $otherScholarship = Scholarship::create([
                'user_id'   => $otherOrganizer->id,
                'name'      => 'Beasiswa Penyelenggara Lain ' . uniqid(),
                'organizer' => 'Yayasan Lain',
                'level'     => 'S1',
                'status'    => 'published',
            ]);

            $otherApplication = ScholarshipApplication::create([
                'scholarship_id' => $otherScholarship->id,
                'user_id'        => $student->id,
                'status'         => ScholarshipApplication::STATUS_SUBMITTED,
                'submitted_at'   => now(),
            ]);
        }

        return compact(
            'organizer',
            'student',
            'draftStudent',
            'scholarship',
            'application',
            'draftApplication',
            'otherOrganizer',
            'otherScholarship',
            'otherApplication'
        );
    }

    /**
     * Menghapus seluruh data uji setelah skenario Dusk selesai.
     */
    protected function cleanupApplicantFixture(array $data): void
    {
        $data['otherApplication']?->delete();
        $data['otherScholarship']?->delete();
        $data['otherOrganizer']?->delete();
        $data['application']?->delete();
        $data['draftApplication']?->delete();
        $data['scholarship']?->delete();
        $data['student']?->delete();
        $data['draftStudent']?->delete();
        $data['organizer']?->delete();
    }
}
