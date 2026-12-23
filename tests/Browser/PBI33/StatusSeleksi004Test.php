<?php

namespace Tests\Browser\PBI33;

use App\Enums\ApplicationStatus;
use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\RecordsResult;
use Tests\DuskTestCase;

class StatusSeleksi004Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_004_sinkronisasi_status_ke_mahasiswa(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.004',
            'Sinkronisasi perubahan status seleksi ke halaman mahasiswa',
            'Positive',
            function () {
                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 004',
                    'email' => 'student.pbi33.004@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213304',
                    'ipk'           => 3.90,
                    'semester'      => 6,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 004',
                    'organizer' => 'Yayasan Dusk Testing',
                    'level'     => 'S1',
                    'status'    => 'published',
                ]);

                $note = 'Selamat! Anda lolos seleksi administrasi dan wawancara.';

                $application = ScholarshipApplication::create([
                    'scholarship_id'    => $scholarship->id,
                    'user_id'           => $student->id,
                    'status'            => ApplicationStatus::Passed->value,
                    'status_note'       => $note,
                    'submitted_at'      => now(),
                    'verified_at'       => now(),
                    'status_changed_at' => now(),
                ]);

                ApplicationDocument::create([
                    'scholarship_application_id' => $application->id,
                    'document_name'              => 'Kartu Tanda Mahasiswa',
                    'file_path'                  => 'documents/ktm_pbi33_004.pdf',
                    'original_name'              => 'ktm_pbi33_004.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => true,
                    'verification_status'        => ApplicationDocument::VERIFICATION_VALID,
                ]);

                $this->browse(function (Browser $browser) use ($student, $application, $note) {
                    $browser->loginAs($student)
                            ->visit('/pendaftaranku')
                            ->waitForText('Daftar Pendaftaran Saya', 10)
                            ->assertSee('Lolos');

                    $browser->visit('/pendaftaranku/' . $application->id)
                            ->waitForText('Kembali ke Pendaftaranku', 10)
                            ->assertSee('Lolos')
                            ->assertSee('Selamat! Kamu Lolos Seleksi.')
                            ->assertSee($note);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.004');
                });
            }
        );
    }
}
