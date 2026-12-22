<?php

namespace Tests\Browser\Katalog;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class KatalogSync008Test extends DuskTestCase
{
    public function testAdminDisplaysExpiredBadgeAndFilterWorks(): void
    {
        $organizer = User::factory()->create([
            'name' => 'DUSK Organizer 008',
            'email' => 'dusk.org008@example.com',
            'role' => User::ROLE_ORGANIZER,
        ]);

        $namaExpired = 'DUSK Beasiswa Expired 008';
        $namaAktif = 'DUSK Beasiswa Aktif 008';

        $expired = Beasiswa::factory()->published()->create([
            'nama' => $namaExpired,
            'penyelenggara' => 'DUSK Lembaga 008',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->subDays(3)->format('Y-m-d'),
        ]);

        $aktif = Beasiswa::factory()->published()->create([
            'nama' => $namaAktif,
            'penyelenggara' => 'DUSK Lembaga 008',
            'jenjang' => 'S1',
            'tanggal_tutup' => now()->addDays(15)->format('Y-m-d'),
        ]);

        try {
            $this->browse(function (Browser $browser) use ($organizer, $namaExpired, $namaAktif) {
                $browser->loginAs($organizer)
                    ->visit('/admin/scholarships')
                    ->assertSee($namaExpired)
                    ->assertSee('Kedaluwarsa')
                    ->assertSee($namaAktif)
                    ->select('#filter-kedaluwarsa', 'sembunyikan')
                    ->waitForLocation('/admin/scholarships')
                    ->assertDontSee($namaExpired)
                    ->assertSee($namaAktif)
                    ->select('#filter-kedaluwarsa', 'hanya')
                    ->waitForLocation('/admin/scholarships')
                    ->assertSee($namaExpired)
                    ->assertDontSee($namaAktif);
            });
        } finally {
            Beasiswa::withTrashed()->whereIn('id', [$expired->id, $aktif->id])->forceDelete();
            Scholarship::whereIn('id', [$expired->id, $aktif->id])->delete();
            $organizer->delete();
        }
    }
}
