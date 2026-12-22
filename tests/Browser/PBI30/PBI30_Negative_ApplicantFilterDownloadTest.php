<?php

namespace Tests\Browser\PBI30;

use App\Models\ScholarshipApplication;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\CreatesApplicantFixtures;
use Tests\DuskTestCase;

class PBI30_Negative_ApplicantFilterDownloadTest extends DuskTestCase
{
    use CreatesApplicantFixtures;

    public function test_search_with_non_matching_keyword_shows_empty_state(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants?scholarship_id=' . $data['scholarship']->id)
                    ->type('input[type="text"][name="q"]', 'NamaTidakAdaDiDatabase999')
                    ->press('Cari')
                    ->waitForText('Belum ada mahasiswa yang mengirim pendaftaran', 3)
                    ->assertDontSee('Dusk Mahasiswa Uji');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }

    public function test_filter_with_unmatched_status_hides_applicant(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants?scholarship_id=' . $data['scholarship']->id)
                    ->select('status', ScholarshipApplication::STATUS_PASSED)
                    ->waitForText('Belum ada mahasiswa yang mengirim pendaftaran', 3)
                    ->assertDontSee('Dusk Mahasiswa Uji');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }

    public function test_other_organizer_cannot_download_applicant_document(): void
    {
        $data = $this->createApplicantFixture(true);
        $doc = $data['application']->documents->first();

        try {
            $this->browse(function (Browser $browser) use ($data, $doc) {
                $browser->loginAs($data['otherOrganizer'])
                    ->visit('/admin/applicants/' . $data['application']->id . '/documents/' . $doc->id . '/download')
                    ->assertSee('403');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }
}
