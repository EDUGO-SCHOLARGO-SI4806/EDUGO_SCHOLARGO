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

class StatusSeleksi001Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_001_ubah_status_ke_diverifikasi(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.001',
            'Ubah status seleksi mahasiswa menjadi Diverifikasi',
            'Positive',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 001',
                    'email' => 'organizer.pbi33.001@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 001',
                    'email' => 'student.pbi33.001@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213301',
                    'ipk'           => 3.75,
                    'semester'      => 5,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 001',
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
                    'file_path'                  => 'documents/ktm_pbi33_001.pdf',
                    'original_name'              => 'ktm_pbi33_001.pdf',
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
                            ->assertSee('Menunggu Verifikasi')
                            ->select('#status_target', ApplicationStatus::Verified->value)
                            ->press('Simpan Status')
                            ->waitForText('Status seleksi pendaftar berhasil diperbarui menjadi "Diverifikasi".', 10)
                            ->assertSee('Diverifikasi');

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.001');
                });

                $this->assertSame(ApplicationStatus::Verified->value, $application->fresh()->status);
            }
        );
    }
}
