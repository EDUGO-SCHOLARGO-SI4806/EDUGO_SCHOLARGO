<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync003Test extends DuskTestCase
{
    public function testChangingStatusToDraftRemovesFromCatalog(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 003',
            'email' => 'dusk.org003@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $nama = 'DUSK Beasiswa Draft 003';
        $beasiswa = Beasiswa::factory()->published()->create([
            'nama' => $nama,
            'penyelenggara' => 'DUSK Lembaga 003',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->addDays(15)->format('Y-m-d'),
        ]);

        try {
            $this->browse(function (Browser $browser) use ($organizer, $beasiswa, $nama) {
                $browser->visit('/beasiswa?q=DUSK+Beasiswa+Draft+003')
                    ->assertSee($nama);

                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships/' . $beasiswa->id . '/edit')
                    ->select('status', 'draft')
                    ->click('#btn-submit')
                    ->waitForText('Data beasiswa berhasil diperbarui.', 10)
                    ->visit('/beasiswa?q=DUSK+Beasiswa+Draft+003')
                    ->assertDontSee($nama);
            });
        } finally {
            Beasiswa::withTrashed()->where('id', $beasiswa->id)->forceDelete();
            Scholarship::where('id', $beasiswa->id)->delete();
            $organizer->delete();
        }
    }
}
