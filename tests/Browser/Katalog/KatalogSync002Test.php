<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync002Test extends DuskTestCase
{
    public function testUpdateNameAndDeadlineImmediatelyReflectsInCatalog(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 002',
            'email' => 'dusk.org002@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $beasiswa = Beasiswa::factory()->published()->create([
            'nama' => 'DUSK Beasiswa Awal 002',
            'penyelenggara' => 'DUSK Lembaga 002',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->addDays(10)->format('Y-m-d'),
        ]);

        $namaBaru = 'DUSK Beasiswa Diperbarui 002';
        $deadlineBaru = now()->addDays(25);

        try {
            $this->browse(function (Browser $browser) use ($organizer, $beasiswa, $namaBaru, $deadlineBaru) {
                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships/' . $beasiswa->id . '/edit')
                    ->clear('name')
                    ->type('name', $namaBaru);

                $formattedDate = $deadlineBaru->format('Y-m-d');
                $browser->script("document.querySelector('[name=end_date]').value='{$formattedDate}'");

                $browser->click('#btn-submit')
                    ->waitForText('Data beasiswa berhasil diperbarui.', 10)
                    ->visit('/beasiswa?q=DUSK+Beasiswa+Diperbarui+002')
                    ->assertSee($namaBaru)
                    ->assertSee('25 hari lagi');
            });
        } finally {
            Beasiswa::withTrashed()->where('id', $beasiswa->id)->forceDelete();
            Scholarship::where('id', $beasiswa->id)->delete();
            $organizer->delete();
        }
    }
}
