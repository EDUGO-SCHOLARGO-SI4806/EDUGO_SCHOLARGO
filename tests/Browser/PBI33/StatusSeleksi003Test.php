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

class StatusSeleksi003Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_003_update_status_tidak_lolos_dengan_catatan(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.003',
            'Update status seleksi Tidak Lolos dengan catatan alasan',
            'Positive',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 003',
                    'email' => 'organizer.pbi33.003@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 003',
                    'email' => 'student.pbi33.003@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213303',
                    'ipk'           => 3.10,
                    'semester'      => 5,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 003',
                    'organizer' => 'Yayasan Dusk Testing',
                    'level'     => 'S1',
                    'status'    => 'published',
                ]);

                $application = ScholarshipApplication::create([
                    'scholarship_id' => $scholarship->id,
                    'user_id'        => $student->id,
                    'status'         => ApplicationStatus::Verified->value,
                    'submitted_at'   => now(),
                    'verified_at'    => now(),
                ]);

                ApplicationDocument::create([
                    'scholarship_application_id' => $application->id,
                    'document_name'              => 'Kartu Tanda Mahasiswa',
                    'file_path'                  => 'documents/ktm_pbi33_003.pdf',
                    'original_name'              => 'ktm_pbi33_003.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => true,
                    'verification_status'        => ApplicationDocument::VERIFICATION_VALID,
                    'verified_by'                => $organizer->id,
                    'verified_at'                => now(),
                ]);

                $reason = 'Berkas IPK belum memenuhi standar minimal program beasiswa.';

                $this->browse(function (Browser $browser) use ($organizer, $application, $reason) {
                    $browser->loginAs($organizer)
                            ->visit('/admin/applicants/' . $application->id)
                            ->waitForText('Status Seleksi', 10)
                            ->select('#status_target', ApplicationStatus::Failed->value)
                            ->type('#status_note', $reason)
                            ->press('Simpan Status')
                            ->waitForText('Konfirmasi Status Final', 5)
                            ->press('Ya, Simpan Status')
                            ->waitForText('Status seleksi pendaftar berhasil diperbarui menjadi "Tidak Lolos".', 10)
                            ->assertSee('Tidak Lolos')
                            ->assertSee($reason);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.003');
                });

                $fresh = $application->fresh();
                $this->assertSame(ApplicationStatus::Failed->value, $fresh->status);
                $this->assertSame($reason, $fresh->status_note);
                $this->assertNotNull($fresh->status_changed_at);
            }
        );
    }
}
