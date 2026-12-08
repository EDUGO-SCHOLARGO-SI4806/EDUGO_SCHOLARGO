<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync001Test extends DuskTestCase
{
    public function testCreatePublishedBeasiswaAppearsInCatalog(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 001',
            'email' => 'dusk.org001@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $nama = 'DUSK Beasiswa Baru Published 001';
        $deadline = now()->addDays(14)->format('Y-m-d');

        try {
            $this->browse(function (Browser $browser) use ($organizer, $nama, $deadline) {
                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships/create')
                    ->type('name', $nama)
                    ->type('organizer_name', 'DUSK Yayasan Pendidikan')
                    ->type('description', 'Deskripsi pengujian DUSK skenario 1.')
                    ->select('level', 'S1')
                    ->select('status', 'published');

                $browser->script("document.querySelector('[name=end_date]').value='{$deadline}'");

                $browser->click('#btn-submit')
                    ->waitForText('Beasiswa berhasil ditambahkan.', 10)
                    ->visit('/beasiswa?q=DUSK+Beasiswa+Baru+Published+001')
                    ->assertSee($nama);
            });
        } finally {
            Beasiswa::withTrashed()->where('nama', $nama)->forceDelete();
            Scholarship::where('name', $nama)->delete();
            $organizer->delete();
        }
    }
}
