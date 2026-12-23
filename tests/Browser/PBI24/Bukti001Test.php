<?php

namespace Tests\Browser\PBI24;

use Laravel\Dusk\Browser;
use App\Models\Beasiswa;
use App\Models\RegistrationPeriod;
use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use App\Models\StudentProfile;
use App\Models\User;
use Tests\DuskTestCase;

class Bukti001Test extends DuskTestCase
{
    private User $student;
    private Beasiswa $scholarship;
    private Scholarship $scholarshipRecord;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        StudentProfile::create([
            'user_id' => $this->student->id, 'nim' => '102022400170',
            'kampus' => 'Universitas Uji', 'program_studi' => 'Informatika',
            'jenjang' => 'S1', 'phone' => '081234567890', 'ipk' => 3.75,
            'semester' => 5, 'tanggal_lahir' => '2004-05-15', 'alamat' => 'Bandung',
        ]);
        // Gunakan ID baru di kedua tabel tanpa menimpa data yang sudah ada.
        $id = max((int) Beasiswa::withTrashed()->max('id'), (int) Scholarship::max('id')) + 1;
        $this->scholarshipRecord = Scholarship::forceCreate([
            'id' => $id, 'name' => 'Beasiswa Uji Nabil', 'organizer' => 'Yayasan Uji',
            'level' => 'S1', 'status' => 'published', 'description' => 'Beasiswa untuk pengujian.',
            'start_date' => today()->subDays(2), 'end_date' => today()->addDays(30),
        ]);
        $this->scholarship = Beasiswa::withoutEvents(fn () => Beasiswa::forceCreate([
            'id' => $id, 'nama' => 'Beasiswa Uji Nabil', 'penyelenggara' => 'Yayasan Uji',
            'jenjang' => 'S1', 'status' => 'published', 'deskripsi' => 'Beasiswa untuk pengujian.',
            'tanggal_buka' => today()->subDays(2), 'tanggal_tutup' => today()->addDays(30),
        ]));
        ScholarshipRequirement::create([
            'scholarship_id' => $this->scholarship->id, 'min_gpa' => 3.25, 'min_semester' => 3,
        ]);
        RegistrationPeriod::create([
            'scholarship_id' => $this->scholarship->id, 'open_date' => today()->subDays(2),
            'close_date' => today()->addDays(30), 'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        if (isset($this->student)) {
            $this->student->favoriteBeasiswas()->detach();
            $this->student->scholarshipApplications()->delete();
            $this->student->studentProfile()->delete();
            $this->student->delete();
        }
        if (isset($this->scholarship)) {
            Beasiswa::withoutEvents(fn () => $this->scholarship->forceDelete());
        }
        if (isset($this->scholarshipRecord)) {
            $id = $this->scholarshipRecord->id;
            RegistrationPeriod::where('scholarship_id', $id)->delete();
            ScholarshipRequirement::where('scholarship_id', $id)->delete();
            $this->scholarshipRecord->delete();
        }
        parent::tearDown();
    }

    public function test_pbi24_unduh_bukti(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->loginAs($this->student);
            $this->submitApplication($browser);
            $browser->assertSee('Unduh Bukti Pendaftaran (PDF)')
                ->script("const a = [...document.querySelectorAll('a')].find(x => x.textContent.includes('Unduh Bukti Pendaftaran')); fetch(a.href).then(async r => { document.body.dataset.receipt = r.ok && (r.headers.get('content-type') || '').includes('application/pdf') && (await r.text()).startsWith('%PDF-') ? 'ok' : 'fail'; }).catch(() => document.body.dataset.receipt = 'fail');");
            $browser->waitUntil('document.body.dataset.receipt !== undefined');
            $this->assertSame('ok', $browser->script('return document.body.dataset.receipt')[0]);
            $browser->screenshot('PBI24-001');
        });
    }

    private function submitApplication(Browser $browser): void
    {
        $browser->visit("/mahasiswa/scholarships/{$this->scholarship->id}/apply")
            ->type('motivation', 'Saya ingin mengembangkan kemampuan akademik melalui beasiswa ini.')
            ->press('Tinjau Pendaftaran →')->waitFor('[name="confirmation"]')
            ->check('confirmation')->press('Kirim Pendaftaran →')
            ->waitForText('Pendaftaran Sudah Dikirim');
    }
}
