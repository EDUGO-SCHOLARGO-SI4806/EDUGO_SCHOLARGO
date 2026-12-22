<?php

namespace Tests\Browser;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class NotifStatus001LolosTest extends DuskTestCase
{
    public function testTcNotifStatus001Lolos(): void
    {
        $organizer = User::where('role', 'penyelenggara')->first();
        $student = User::where('role', 'mahasiswa')->first();
        $scholarship = Scholarship::first();

        $application = ScholarshipApplication::create([
            'scholarship_id'    => $scholarship->id,
            'user_id'           => $student->id,
            'registration_code' => 'DUSK-' . uniqid(),
            'status'            => 'verified',
            'submitted_at'      => now(),
            'verified_at'       => now(),
        ]);

        $this->browse(function (Browser $browser) use ($organizer, $application) {
            $browser->loginAs($organizer)
                ->visit('/admin/applicants/' . $application->id)
                ->select('status', 'passed')
                ->type('status_note', 'Selamat lolos seleksi')
                ->press('Simpan Status')
                ->waitForText('Konfirmasi Status Final')
                ->press('Ya, Simpan Status')
                ->waitForText('Status seleksi pendaftar berhasil diperbarui');

            $browser->loginAs($application->user)
                ->visit('/notifikasi')
                ->assertSee('Selamat! Anda dinyatakan LOLOS seleksi')
                ->assertSee('Selamat lolos seleksi');
        });
    }
}
