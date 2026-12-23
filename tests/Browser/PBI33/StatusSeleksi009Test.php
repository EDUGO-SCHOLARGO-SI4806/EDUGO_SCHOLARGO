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

class StatusSeleksi009Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_009_batas_maksimal_karakter_catatan(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.009',
            'Validasi batas maksimal karakter catatan seleksi (> 500 karakter)',
            'Negative',
            function () {
                $organizer = User::factory()->create([
                    'name'  => 'Organizer PBI33 009',
                    'email' => 'organizer.pbi33.009@example.com',
                    'role'  => User::ROLE_ORGANIZER,
                ]);

                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 009',
                    'email' => 'student.pbi33.009@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213309',
                    'ipk'           => 3.65,
                    'semester'      => 5,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 009',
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
                    'file_path'                  => 'documents/ktm_pbi33_009.pdf',
                    'original_name'              => 'ktm_pbi33_009.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => true,
                    'verification_status'        => ApplicationDocument::VERIFICATION_VALID,
                    'verified_by'                => $organizer->id,
                    'verified_at'                => now(),
                ]);

                $longNote = str_repeat('A', 510);

                $this->browse(function (Browser $browser) use ($organizer, $application, $longNote) {
                    $browser->loginAs($organizer)
                            ->visit('/admin/applicants/' . $application->id)
                            ->waitForText('Status Seleksi', 10)
                            ->select('#status_target', ApplicationStatus::Failed->value);

                    $browser->script("
                        const el = document.querySelector('#status_note');
                        el.removeAttribute('maxlength');
                        el.value = '{$longNote}';
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                    ");

                    $browser->press('Simpan Status')
                            ->waitForText('Konfirmasi Status Final', 5)
                            ->press('Ya, Simpan Status')
                            ->waitForText('Catatan seleksi maksimal 500 karakter.', 10);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.009');
                });

                $this->assertSame(ApplicationStatus::Verified->value, $application->fresh()->status);
            }
        );
    }
}
