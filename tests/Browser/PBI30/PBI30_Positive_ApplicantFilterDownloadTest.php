<?php

namespace Tests\Browser\PBI30;

use App\Models\ScholarshipApplication;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\CreatesApplicantFixtures;
use Tests\DuskTestCase;

class PBI30_Positive_ApplicantFilterDownloadTest extends DuskTestCase
{
    use CreatesApplicantFixtures;

    public function test_organizer_can_search_and_filter_applicants_by_status(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants?scholarship_id=' . $data['scholarship']->id)
                    ->type('input[type="text"][name="q"]', 'Dusk Mahasiswa Uji')
                    ->press('Cari')
                    ->waitForText('Dusk Mahasiswa Uji', 3)
                    ->assertSee('Dusk Mahasiswa Uji')
                    ->select('status', ScholarshipApplication::STATUS_SUBMITTED)
                    ->waitForText('Dusk Mahasiswa Uji', 3)
                    ->assertSee('Dusk Mahasiswa Uji');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }

    public function test_organizer_sees_download_button_on_applicant_detail(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants/' . $data['application']->id)
                    ->assertSee('Transkrip Nilai Dusk')
                    ->assertSee('Unduh Berkas')
                    ->assertAttribute('a[href*="/documents/"][href*="/download"]', 'href', route('applicants.documents.download', [$data['application']->id, $data['application']->documents->first()->id]));
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }
}
