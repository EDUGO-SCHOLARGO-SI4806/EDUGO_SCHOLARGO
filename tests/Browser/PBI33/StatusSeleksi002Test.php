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

class StatusSeleksi002Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_002_tolak_ubah_status_lolos_saat_dokumen_tidak_valid(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.002',
            'Tolak ubah status Lolos saat ada dokumen Tidak Valid',
            'Negative',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 002',
                    'email' => 'organizer.pbi33.002@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 002',
                    'email' => 'student.pbi33.002@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213302',
                    'ipk'           => 3.60,
                    'semester'      => 5,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 002',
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
                    'file_path'                  => 'documents/ktm_pbi33_002.pdf',
                    'original_name'              => 'ktm_pbi33_002.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => false,
                    'verification_status'        => ApplicationDocument::VERIFICATION_INVALID,
                    'validation_note'            => 'Dokumen perlu diperiksa ulang.',
                    'verification_note'          => 'Dokumen perlu diperiksa ulang.',
                    'verified_by'                => $organizer->id,
                    'verified_at'                => now(),
                ]);

                $this->browse(function (Browser $browser) use ($organizer, $application) {
                    $browser->loginAs($organizer)
                            ->visit('/admin/applicants/' . $application->id)
                            ->waitForText('Status Seleksi', 10)
                            ->assertMissing('#status_target option[value="passed"]')
                            ->assertMissing('#status_target option[value="verified"]')
                            ->assertSee('Tandai semua berkas Valid untuk membuka opsi Diverifikasi');

                    // Uji proteksi server-side dengan menyisipkan opsi Lolos lalu mengirim form
                    $browser->script("
                        const sel = document.querySelector('#status_target');
                        const opt = document.createElement('option');
                        opt.value = 'passed';
                        opt.text = 'Lolos';
                        sel.appendChild(opt);
                    ");

                    $browser->select('#status_target', ApplicationStatus::Passed->value)
                            ->press('Simpan Status')
                            ->waitForText('Konfirmasi Status Final', 5)
                            ->press('Ya, Simpan Status')
                            ->waitForText('tidak diperbolehkan.', 10);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.002');
                });

                $this->assertSame(ApplicationStatus::Submitted->value, $application->fresh()->status);
            }
        );
    }
}
