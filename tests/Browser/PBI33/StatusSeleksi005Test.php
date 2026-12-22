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

class StatusSeleksi005Test extends DuskTestCase
{
    use DatabaseMigrations, RecordsResult;

    public function test_tc_status_seleksi_005_mahasiswa_tidak_bisa_ubah_status_sendiri(): void
    {
        $this->runCase(
            'PBI #33',
            'TC.StatusSeleksi.005',
            'Mahasiswa tidak dapat mengubah status seleksinya sendiri (403 Forbidden)',
            'Negative',
            function () {
                $student = User::factory()->create([
                    'name'  => 'Mahasiswa PBI33 005',
                    'email' => 'student.pbi33.005@example.com',
                    'role'  => User::ROLE_STUDENT,
                ]);

                StudentProfile::create([
                    'user_id'       => $student->id,
                    'nim'           => '1202213305',
                    'ipk'           => 3.55,
                    'semester'      => 5,
                    'program_studi' => 'Sistem Informasi',
                    'kampus'        => 'Telkom University',
                ]);

                $scholarship = Scholarship::create([
                    'name'      => 'Beasiswa Uji StatusSeleksi 005',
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
                    'file_path'                  => 'documents/ktm_pbi33_005.pdf',
                    'original_name'              => 'ktm_pbi33_005.pdf',
                    'mime_type'                  => 'application/pdf',
                    'file_size'                  => 102400,
                    'is_valid'                   => true,
                    'verification_status'        => ApplicationDocument::VERIFICATION_VALID,
                ]);

                $this->browse(function (Browser $browser) use ($student, $application) {
                    $browser->loginAs($student)
                            ->visit('/pendaftaranku/' . $application->id)
                            ->waitForText('Kembali ke Pendaftaranku', 10);

                    $actionUrl = '/admin/applications/' . $application->id . '/status';
                    $browser->script("
                        const token = document.querySelector('input[name=\"_token\"]').value;
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '{$actionUrl}';
                        [['_token', token], ['_method', 'PATCH'], ['status', 'passed']].forEach(([k, v]) => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = k;
                            input.value = v;
                            form.appendChild(input);
                        });
                        document.body.appendChild(form);
                        form.submit();
                    ");

                    $browser->waitForText('403', 10);

                    $this->shot($browser, 'PBI33_TC.StatusSeleksi.005');
                });

                $this->assertSame(ApplicationStatus::Submitted->value, $application->fresh()->status);
            }
        );
    }
}
