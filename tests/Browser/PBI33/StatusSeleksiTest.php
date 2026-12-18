<?php

namespace Tests\Browser\PBI33;

use App\Enums\ApplicationStatus;
use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class StatusSeleksiTest extends DuskTestCase
{
    private function prepareApplicantState(string $status, bool $allValid = true, ?string $note = null): ScholarshipApplication
    {
        $student = User::where('email', 'nadia.ramadhani@student.ui.ac.id')->firstOrFail();

        $application = ScholarshipApplication::query()
            ->where('user_id', $student->id)
            ->orderBy('id')
            ->first();

        if (! $application) {
            $scholarship = Scholarship::query()->orderBy('id')->firstOrFail();
            $application = ScholarshipApplication::create([
                'scholarship_id' => $scholarship->id,
                'user_id' => $student->id,
                'registration_code' => 'REG-DUSK-PBI33',
                'status' => $status,
                'submitted_at' => now(),
            ]);
        }

        $application->forceFill([
            'status' => $status,
            'status_note' => $note,
            'status_changed_at' => $note !== null || in_array($status, [ApplicationStatus::Passed->value, ApplicationStatus::Failed->value], true)
                ? now()
                : null,
            'verified_at' => $status === ApplicationStatus::Verified->value ? now() : null,
        ])->save();

        $docs = $application->documents()->get();
        if ($docs->isEmpty()) {
            ApplicationDocument::create([
                'scholarship_application_id' => $application->id,
                'document_name' => 'Kartu Tanda Mahasiswa',
                'file_path' => 'documents/dummy_ktm.pdf',
                'original_name' => 'KTM_Nadia.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 102400,
                'is_valid' => $allValid,
                'verification_status' => $allValid
                    ? ApplicationDocument::VERIFICATION_VALID
                    : ApplicationDocument::VERIFICATION_INVALID,
                'validation_note' => $allValid ? null : 'Dokumen perlu diperiksa ulang.',
                'verification_note' => $allValid ? null : 'Dokumen perlu diperiksa ulang.',
            ]);
        } else {
            foreach ($docs as $index => $doc) {
                $docValid = $allValid ? true : ($index > 0);
                $doc->forceFill([
                    'is_valid' => $docValid,
                    'verification_status' => $docValid
                        ? ApplicationDocument::VERIFICATION_VALID
                        : ApplicationDocument::VERIFICATION_INVALID,
                    'validation_note' => $docValid ? null : 'Dokumen tidak terbaca.',
                    'verification_note' => $docValid ? null : 'Dokumen tidak terbaca.',
                ])->save();
            }
        }

        return $application->fresh(['documents', 'user']);
    }

    private function loginAsOrganizer(Browser $browser): void
    {
        $browser->visit('/login');

        if ($browser->element('input[name="email"]')) {
            $browser->type('email', 'penyelenggara.disetujui@scholargo.test')
                ->type('password', 'password')
                ->press('Masuk ke Akun')
                ->waitForLocation('/admin/scholarships', 10);
        }
    }

    public function test_tc_status_seleksi_001_ubah_status_ke_diverifikasi(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Submitted->value, true);

        $this->browse(function (Browser $browser) use ($application) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
                ->waitForText('Status Seleksi', 10)
                ->assertSee('Menunggu Verifikasi')
                ->select('#status_target', ApplicationStatus::Verified->value)
                ->press('Simpan Status')
                ->waitForText('Status seleksi pendaftar berhasil diperbarui menjadi "Diverifikasi".', 10)
                ->assertSee('Diverifikasi');

            $browser->screenshot('TC_StatusSeleksi_001');
        });

        $this->assertSame(ApplicationStatus::Verified->value, $application->fresh()->status);
    }

    public function test_tc_status_seleksi_006_tolak_tidak_lolos_tanpa_catatan(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Submitted->value, true);

        $this->browse(function (Browser $browser) use ($application) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
                ->waitForText('Status Seleksi', 10)
                ->select('#status_target', ApplicationStatus::Failed->value)
                ->clear('#status_note')
                ->script("document.querySelector('#status_target').closest('form').setAttribute('novalidate', 'novalidate');");

            $browser->press('Simpan Status')
                ->waitForText('Catatan alasan wajib diisi jika status diubah menjadi Tidak Lolos.', 10);

            $browser->screenshot('TC_StatusSeleksi_006');
        });

        $this->assertSame(ApplicationStatus::Submitted->value, $application->fresh()->status);
    }

    public function test_tc_status_seleksi_007_status_final_tidak_bisa_diubah(): void
    {
        $application = $this->prepareApplicantState(
            ApplicationStatus::Passed->value,
            true,
            'Selamat, seluruh persyaratan terpenuhi.'
        );

        $this->browse(function (Browser $browser) use ($application) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
                ->waitForText('Status Seleksi', 10)
                ->assertSee('Lolos')
                ->assertSee('Status Seleksi Terkunci (Final)')
                ->assertSee('bersifat final sehingga tidak dapat diubah lagi.')
                ->assertMissing('#status_target')
                ->assertDontSee('Simpan Status');

            $browser->screenshot('TC_StatusSeleksi_007');
        });

        $this->assertSame(ApplicationStatus::Passed->value, $application->fresh()->status);
    }

    public function test_tc_status_seleksi_002_tolak_ubah_status_lolos_saat_dokumen_tidak_valid(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Submitted->value, false);

        $this->browse(function (Browser $browser) use ($application) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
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

            $browser->screenshot('TC_StatusSeleksi_002');
        });

        $this->assertSame(ApplicationStatus::Submitted->value, $application->fresh()->status);
    }

    public function test_tc_status_seleksi_003_update_status_tidak_lolos_dengan_catatan(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Verified->value, true);
        $reason = 'Berkas IPK belum memenuhi standar minimal program beasiswa.';

        $this->browse(function (Browser $browser) use ($application, $reason) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
                ->waitForText('Status Seleksi', 10)
                ->select('#status_target', ApplicationStatus::Failed->value)
                ->type('#status_note', $reason)
                ->press('Simpan Status')
                ->waitForText('Konfirmasi Status Final', 5)
                ->press('Ya, Simpan Status')
                ->waitForText('Status seleksi pendaftar berhasil diperbarui menjadi "Tidak Lolos".', 10)
                ->assertSee('Tidak Lolos')
                ->assertSee($reason);

            $browser->screenshot('TC_StatusSeleksi_003');
        });

        $fresh = $application->fresh();
        $this->assertSame(ApplicationStatus::Failed->value, $fresh->status);
        $this->assertSame($reason, $fresh->status_note);
        $this->assertNotNull($fresh->status_changed_at);
    }

    public function test_tc_status_seleksi_004_sinkronisasi_status_ke_mahasiswa(): void
    {
        $note = 'Selamat! Anda lolos seleksi administrasi dan wawancara.';
        $application = $this->prepareApplicantState(ApplicationStatus::Passed->value, true, $note);

        $this->browse(function (Browser $browser) use ($application, $note) {
            $browser->driver->manage()->deleteAllCookies();

            $browser->visit('/login')
                ->type('email', 'nadia.ramadhani@student.ui.ac.id')
                ->type('password', 'password123')
                ->press('Masuk ke Akun')
                ->waitForLocation('/beasiswa', 10);

            $browser->visit('/pendaftaranku')
                ->waitForText('Daftar Pendaftaran Saya', 10)
                ->assertSee('Lolos');

            $browser->visit('/pendaftaranku/' . $application->id)
                ->waitForText('Kembali ke Pendaftaranku', 10)
                ->assertSee('Lolos')
                ->assertSee('Selamat! Kamu Lolos Seleksi.')
                ->assertSee($note);

            $browser->screenshot('TC_StatusSeleksi_004');

            // Bersihkan sesi mahasiswa agar test berikutnya bisa login sesuai peran masing-masing
            $browser->driver->manage()->deleteAllCookies();
        });
    }

    public function test_tc_status_seleksi_005_mahasiswa_tidak_bisa_ubah_status_sendiri(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Submitted->value, true);

        $this->browse(function (Browser $browser) use ($application) {
            $browser->driver->manage()->deleteAllCookies();

            $browser->visit('/login')
                ->type('email', 'nadia.ramadhani@student.ui.ac.id')
                ->type('password', 'password123')
                ->press('Masuk ke Akun')
                ->waitForLocation('/beasiswa', 10);

            $browser->visit('/pendaftaranku/' . $application->id)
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

            $browser->pause(1500);
            $browser->screenshot('TC_StatusSeleksi_005');

            $browser->driver->manage()->deleteAllCookies();
        });

        $this->assertSame(ApplicationStatus::Submitted->value, $application->fresh()->status);
    }

    public function test_tc_status_seleksi_008_tolak_langsung_dari_menunggu_verifikasi(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Submitted->value, false);
        $reason = 'Dokumen KTM tidak valid dan tidak diperbaiki hingga batas waktu.';

        $this->browse(function (Browser $browser) use ($application, $reason) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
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

            $browser->screenshot('TC_StatusSeleksi_008');
        });

        $fresh = $application->fresh();
        $this->assertSame(ApplicationStatus::Failed->value, $fresh->status);
        $this->assertSame($reason, $fresh->status_note);
        $this->assertNotNull($fresh->status_changed_at);
    }

    public function test_tc_status_seleksi_009_batas_maksimal_karakter_catatan(): void
    {
        $application = $this->prepareApplicantState(ApplicationStatus::Verified->value, true);
        $longNote = str_repeat('A', 510);

        $this->browse(function (Browser $browser) use ($application, $longNote) {
            $this->loginAsOrganizer($browser);

            $browser->visit('/admin/applicants/' . $application->id)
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

            $browser->screenshot('TC_StatusSeleksi_009');
        });

        $this->assertSame(ApplicationStatus::Verified->value, $application->fresh()->status);
    }
}
