<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync004Test extends DuskTestCase
{
    public function testSoftDeleteRemovesFromCatalog(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 004',
            'email' => 'dusk.org004@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $nama = 'DUSK Beasiswa SoftDelete 004';
        $beasiswa = Beasiswa::factory()->published()->create([
            'nama' => $nama,
            'penyelenggara' => 'DUSK Lembaga 004',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->addDays(15)->format('Y-m-d'),
        ]);

        try {
            $this->browse(function (Browser $browser) use ($organizer, $beasiswa, $nama) {
                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships/' . $beasiswa->id)
                    ->click('button.btn-danger')
                    ->waitForDialog()
                    ->acceptDialog()
                    ->waitForText('berhasil dipindahkan ke arsip beasiswa', 10)
                    ->visit('/beasiswa?q=DUSK+Beasiswa+SoftDelete+004')
                    ->assertDontSee($nama);
            });

            $this->assertSoftDeleted('beasiswas', ['id' => $beasiswa->id]);
        } finally {
            Beasiswa::withTrashed()->where('id', $beasiswa->id)->forceDelete();
            Scholarship::where('id', $beasiswa->id)->delete();
            $organizer->delete();
        }
    }
}
