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

class StatusSeleksi008Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_008_tolak_langsung_dari_menunggu_verifikasi(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.008',
            'Menolak langsung dari Menunggu Verifikasi saat ada dokumen tidak valid',
            'Positive',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 008',
                    'email' => 'organizer.pbi33.008@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 008',
                    'email' => 'student.pbi33.008@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213308',
                    'ipk'           => 3.30,
                    'semester'      => 4,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 008',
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
                    'file_path'                  => 'documents/ktm_pbi33_008.pdf',
                    'original_name'              => 'ktm_pbi33_008.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => false,
                    'verification_status'        => ApplicationDocument::VERIFICATION_INVALID,
                    'validation_note'            => 'Dokumen perlu diperiksa ulang.',
                    'verification_note'          => 'Dokumen perlu diperiksa ulang.',
                    'verified_by'                => $organizer->id,
                    'verified_at'                => now(),
                ]);

                $reason = 'Dokumen KTM tidak valid dan tidak diperbaiki hingga batas waktu.';

                $this->browse(function (Browser $browser) use ($organizer, $application, $reason) {
                    $browser->loginAs($organizer)
                            ->visit('/admin/applicants/' . $application->id)
                            ->waitForText('Status Seleksi', 10)
                            ->assertSee('Menunggu Verifikasi')
                            ->assertMissing('#status_target option[value="verified"]')
                            ->select('#status_target', ApplicationStatus::Failed->value)
                            ->type('#status_note', $reason)
                            ->press('Simpan Status')
                            ->waitForText('Konfirmasi Status Final', 5)
                            ->press('Ya, Simpan Status')
                            ->waitForText('Status seleksi pendaftar berhasil diperbarui menjadi "Tidak Lolos".', 10)
                            ->assertSee('Tidak Lolos')
                            ->assertSee($reason);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.008');
                });

                $fresh = $application->fresh();
                $this->assertSame(ApplicationStatus::Failed->value, $fresh->status);
                $this->assertSame($reason, $fresh->status_note);
                $this->assertNotNull($fresh->status_changed_at);
            }
        );
    }
}
