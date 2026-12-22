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

class StatusSeleksi007Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_007_status_final_tidak_bisa_diubah(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.007',
            'Status final (Lolos / Tidak Lolos) tidak dapat diubah lagi',
            'Negative',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 007',
                    'email' => 'organizer.pbi33.007@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 007',
                    'email' => 'student.pbi33.007@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213307',
                    'ipk'           => 3.85,
                    'semester'      => 6,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 007',
                    'organizer' => 'Yayasan Dusk Testing',
                    'level'     => 'S1',
                    'status'    => 'published',
                ]);

                $application = ScholarshipApplication::create([
                    'scholarship_id'    => $scholarship->id,
                    'user_id'           => $student->id,
                    'status'            => ApplicationStatus::Passed->value,
                    'status_note'       => 'Selamat, seluruh persyaratan terpenuhi.',
                    'submitted_at'      => now(),
                    'verified_at'       => now(),
                    'status_changed_at' => now(),
                ]);

                ApplicationDocument::create([
                    'scholarship_application_id' => $application->id,
                    'document_name'              => 'Kartu Tanda Mahasiswa',
                    'file_path'                  => 'documents/ktm_pbi33_007.pdf',
                    'original_name'              => 'ktm_pbi33_007.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => true,
                    'verification_status'        => ApplicationDocument::VERIFICATION_VALID,
                    'verified_by'                => $organizer->id,
                    'verified_at'                => now(),
                ]);

                $this->browse(function (Browser $browser) use ($organizer, $application) {
                    $browser->loginAs($organizer)
                            ->visit('/admin/applicants/' . $application->id)
                            ->waitForText('Status Seleksi', 10)
                            ->assertSee('Lolos')
                            ->assertSee('Status Seleksi Terkunci (Final)')
                            ->assertSee('bersifat final sehingga tidak dapat diubah lagi.')
                            ->assertMissing('#status_target')
                            ->assertDontSee('Simpan Status');

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.007');
                });

                $this->assertSame(ApplicationStatus::Passed->value, $application->fresh()->status);
            }
        );
    }
}
