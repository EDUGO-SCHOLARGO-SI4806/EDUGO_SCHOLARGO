<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync007Test extends DuskTestCase
{
    public function testExpiredBeasiswaHiddenFromStudentCatalogButVisibleInAdmin(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 007',
            'email' => 'dusk.org007@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $nama = 'DUSK Beasiswa Kedaluwarsa 007';
        $beasiswa = Beasiswa::factory()->published()->create([
            'nama' => $nama,
            'penyelenggara' => 'DUSK Lembaga 007',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->subDays(2)->format('Y-m-d'),
        ]);

        try {
            $this->browse(function (Browser $browser) use ($organizer, $nama) {
                $browser->visit('/beasiswa?q=DUSK+Beasiswa+Kedaluwarsa+007')
                    ->assertDontSee($nama);

                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships')
                    ->assertSee($nama);
            });
        } finally {
            Beasiswa::withTrashed()->where('id', $beasiswa->id)->forceDelete();
            Scholarship::where('id', $beasiswa->id)->delete();
            $organizer->delete();
        }
    }
}
