<?php

namespace Tests\Browser;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use App\Notifications\ApplicationStatusChanged;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DaftarNotif002TandaiSemuaTest extends DuskTestCase
{
    public function testTcDaftarNotif002TandaiSemua(): void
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
        $student->notify(new ApplicationStatusChanged($application));

        $this->browse(function (Browser $browser) use ($student) {
            $browser->loginAs($student)
                ->visit('/notifikasi')
                ->assertSee('Tandai semua dibaca')
                ->press('Tandai semua dibaca')
                ->assertDontSee('Baru')
                ->assertDontSee('Tandai semua dibaca');
        });
    }
}
