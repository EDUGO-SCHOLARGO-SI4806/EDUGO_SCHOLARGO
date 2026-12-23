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

class StatusSeleksi006Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_006_tolak_tidak_lolos_tanpa_catatan(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.006',
            'Menolak perubahan status Tidak Lolos tanpa catatan alasan',
            'Negative',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 006',
                    'email' => 'organizer.pbi33.006@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 006',
                    'email' => 'student.pbi33.006@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213306',
                    'ipk'           => 3.50,
                    'semester'      => 5,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 006',
                    'organizer' => 'Yayasan Dusk Testing',
                    'level'     => 'S1',
                    'status'    => 'published',
                ]);

                $application = ScholarshipApplication::create([
                    'scholarship_id' => $scholarship->id,
                    'user_id'        => $student->id,
                    'status'         => ApplicationStatus::Submitted->value,
                    'submitted_at'   => now(),
                ]);

                ApplicationDocument::create([
                    'scholarship_application_id' => $application->id,
                    'document_name'              => 'Kartu Tanda Mahasiswa',
                    'file_path'                  => 'documents/ktm_pbi33_006.pdf',
                    'original_name'              => 'ktm_pbi33_006.pdf',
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
                            ->select('#status_target', ApplicationStatus::Failed->value)
                            ->clear('#status_note')
                            ->script("document.querySelector('#status_target').closest('form').setAttribute('novalidate', 'novalidate');");

                    $browser->press('Simpan Status')
                            ->waitForText('Catatan alasan wajib diisi jika status diubah menjadi Tidak Lolos.', 10);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.006');
                });

                $this->assertSame(ApplicationStatus::Submitted->value, $application->fresh()->status);
            }
        );
    }
}
