<?php

namespace Tests\Browser\PBI29;

use Laravel\Dusk\Browser;
use Tests\Browser\Support\CreatesApplicantFixtures;
use Tests\DuskTestCase;

class PBI29_Positive_ApplicantDetailPreviewTest extends DuskTestCase
{
    use CreatesApplicantFixtures;

    public function test_organizer_can_view_applicant_detail_and_preview_document(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants/' . $data['application']->id)
                    ->assertSee('Dusk Mahasiswa Uji')
                    ->assertSee('3.88')
                    ->assertSee('Transkrip Nilai Dusk')
                    ->assertSee('KTM Aktif Dusk')
                    ->press('Lihat Berkas')
                    ->waitFor('iframe[title="Pratinjau Dokumen"]', 5)
                    ->assertPresent('iframe[title="Pratinjau Dokumen"]');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }

    public function test_organizer_can_switch_document_on_detail_page(): void
    {
        $data = $this->createApplicantFixture();

        try {
            $this->browse(function (Browser $browser) use ($data) {
                $browser->loginAs($data['organizer'])
                    ->visit('/admin/applicants/' . $data['application']->id)
                    ->assertSee('Transkrip Nilai Dusk')
                    ->press('KTM Aktif Dusk')
                    ->waitForText('ktm_dusk.pdf', 3)
                    ->assertSee('ktm_dusk.pdf');
            });
        } finally {
            $this->cleanupApplicantFixture($data);
        }
    }
}
