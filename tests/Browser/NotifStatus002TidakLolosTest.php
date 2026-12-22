<?php

namespace Tests\Browser;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class NotifStatus002TidakLolosTest extends DuskTestCase
{
    public function testTcNotifStatus002TidakLolos(): void
    {
        $organizer = User::where('role', 'penyelenggara')->first();
        $student = User::where('role', 'mahasiswa')->first();
        $scholarship = Scholarship::first();

        $application = ScholarshipApplication::create([
            'scholarship_id'    => $scholarship->id,
            'user_id'           => $student->id,
            'registration_code' => 'DUSK-' . uniqid(),
            'status'            => 'submitted',
            'submitted_at'      => now(),
        ]);

        $this->browse(function (Browser $browser) use ($organizer, $application) {
            $browser->loginAs($organizer)
                ->visit('/admin/applicants/' . $application->id)
                ->select('status', 'failed')
                ->type('status_note', 'Kuota sudah terpenuhi')
                ->press('Simpan Status')
                ->waitForText('Konfirmasi Status Final')
                ->press('Ya, Simpan Status')
                ->waitForText('Status seleksi pendaftar berhasil diperbarui');

            $browser->loginAs($application->user)
                ->visit('/notifikasi')
                ->assertSee('Mohon maaf, Anda dinyatakan tidak lolos seleksi')
                ->assertSee('Kuota sudah terpenuhi');
        });
    }
}
