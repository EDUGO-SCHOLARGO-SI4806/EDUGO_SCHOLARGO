<?php

namespace Tests\Browser\PBI29;

use Laravel\Dusk\Browser;
use Tests\Browser\Support\CreatesApplicantFixtures;
use Tests\DuskTestCase;

class PBI29_Negative_ApplicantDetailPreviewTest extends DuskTestCase
{
    use CreatesApplicantFixtures;

    public function test_draft_application_detail_returns_not_found(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants/' . $data['draftApplication']->id)
                    ->assertSee('404');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }

    public function test_organizer_cannot_view_other_organizer_applicant_detail(): void
    {
        $data = $this->createApplicantFixture(true);

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants/' . $data['otherApplication']->id)
                    ->assertSee('403');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }
}
