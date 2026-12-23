<?php

namespace Tests\Browser;

use App\Models\ApplicationDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class NotifDokumen001TidakValidTest extends DuskTestCase
{
    public function testTcNotifDokumen001TidakValid(): void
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

        $doc = ApplicationDocument::create([
            'scholarship_application_id' => $application->id,
            'document_name'              => 'KTM',
            'file_path'                  => 'dummy.pdf',
            'original_name'              => 'ktm.pdf',
            'verification_status'        => 'pending',
        ]);

        $this->browse(function (Browser $browser) use ($organizer, $doc) {
            $browser->loginAs($organizer)
                ->visit('/admin/applicants/' . $doc->scholarship_application_id)
                ->type('validation_note', 'Dokumen buram')
                ->press('Tandai Tidak Valid')
                ->waitForText('berhasil ditandai Tidak Valid');

            $browser->loginAs($doc->application->user)
                ->visit('/notifikasi')
                ->assertSee('dinyatakan tidak valid (tidak lolos pemberkasan)')
                ->assertSee('Dokumen buram');
        });
    }
}
