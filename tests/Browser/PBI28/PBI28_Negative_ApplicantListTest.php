<?php

namespace Tests\Browser\PBI28;

use Laravel\Dusk\Browser;
use Tests\Browser\Support\CreatesApplicantFixtures;
use Tests\DuskTestCase;

class PBI28_Negative_ApplicantListTest extends DuskTestCase
{
    use CreatesApplicantFixtures;

    public function test_non_organizer_cannot_access_applicants_page(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['student'])
                    ->visit('/admin/applicants')
                    ->assertSee('403');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }

    public function test_organizer_cannot_filter_other_organizer_scholarship(): void
    {
        $data = $this->createApplicantFixture(true);

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants?scholarship_id=' . $data['otherScholarship']->id)
                    ->assertSee('403');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }
}
