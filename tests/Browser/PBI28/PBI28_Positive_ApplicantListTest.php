<?php

namespace Tests\Browser\PBI28;

use Laravel\Dusk\Browser;
use Tests\Browser\Support\CreatesApplicantFixtures;
use Tests\DuskTestCase;

class PBI28_Positive_ApplicantListTest extends DuskTestCase
{
    use CreatesApplicantFixtures;

    public function test_organizer_can_view_applicants_and_exclude_draft(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants?scholarship_id=' . $data['scholarship']->id)
                    ->assertSee('Daftar Pendaftar')
                    ->assertSee('Dusk Mahasiswa Uji')
                    ->assertDontSee('Dusk Mahasiswa Draft')
                    ->assertSee('Lihat Detail');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }
}
