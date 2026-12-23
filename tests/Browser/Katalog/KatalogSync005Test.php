<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync005Test extends DuskTestCase
{
    public function testRestorePublishedBeasiswaReappearsInCatalog(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 005',
            'email' => 'dusk.org005@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $nama = 'DUSK Beasiswa Restore 005';
        $beasiswa = Beasiswa::factory()->published()->create([
            'nama' => $nama,
            'penyelenggara' => 'DUSK Lembaga 005',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->addDays(20)->format('Y-m-d'),
        ]);
        $beasiswa->delete();

        try {
            $this->browse(function (Browser $browser) use ($organizer, $beasiswa, $nama) {
                $browser->visit('/beasiswa?q=DUSK+Beasiswa+Restore+005')
                    ->assertDontSee($nama);

                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships/trashed')
                    ->assertSee($nama)
                    ->click('form[action$="/admin/scholarships/' . $beasiswa->id . '/restore"] button[type="submit"]')
                    ->waitForText('berhasil dipulihkan dari arsip', 10)
                    ->visit('/beasiswa?q=DUSK+Beasiswa+Restore+005')
                    ->assertSee($nama);
            });
        } finally {
            Beasiswa::withTrashed()->where('id', $beasiswa->id)->forceDelete();
            Scholarship::where('id', $beasiswa->id)->delete();
            $organizer->delete();
        }
    }
}
