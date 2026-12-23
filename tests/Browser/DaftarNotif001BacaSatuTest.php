<?php

namespace Tests\Browser;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use App\Notifications\ApplicationStatusChanged;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DaftarNotif001BacaSatuTest extends DuskTestCase
{
    public function testTcDaftarNotif001BacaSatu(): void
    {
        $student = User::where('role', 'mahasiswa')->first();
        $scholarship = Scholarship::first();

        $application = ScholarshipApplication::create([
            'scholarship_id'    => $scholarship->id,
            'user_id'           => $student->id,
            'registration_code' => 'DUSK-' . uniqid(),
            'status'            => 'passed',
            'submitted_at'      => now(),
        ]);

        $student->notifications()->delete();
        $student->notify(new ApplicationStatusChanged($application));

        $this->browse(function (Browser $browser) use ($student, $application) {
            $browser->loginAs($student)
                ->visit('/beasiswa')
                ->assertSee('Notifikasi')
                ->visit('/notifikasi')
                ->assertSee('Baru')
                ->click('.doc-item')
                ->waitForLocation('/pendaftaranku/' . $application->id)
                ->assertPathIs('/pendaftaranku/' . $application->id);
        });
    }
}
