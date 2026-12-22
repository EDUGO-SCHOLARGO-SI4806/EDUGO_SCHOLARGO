<?php
// PBI 34: Melihat Status Pendaftaran Beasiswa
namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class StatusPendaftaranTest extends DuskTestCase
{
    public function test_statusPendaftaranPositive(): void
    {
        $budi = User::where('email', 'budi@mahasiswa.test')->first();

        $this->browse(function (Browser $browser) use ($budi) {
            $browser->loginAs($budi)
                ->visit('/pendaftaran')
                ->assertPathIs('/pendaftaran')
                ->assertSee('Daftar Pendaftaran Saya')
                ->assertPresent('.card')
                ->assertSee('Beasiswa Pendidikan Merdeka')
                ->assertSee('Dalam Seleksi');
        });
    }

    public function test_statusPendaftaranNegative(): void
    {
        // Dimas belum pernah daftar beasiswa apa pun
        $dimas = User::where('email', 'dimas@mahasiswa.test')->first();

        $this->browse(function (Browser $browser) use ($dimas) {
            $browser->loginAs($dimas)
                ->visit('/pendaftaran')
                ->assertPathIs('/pendaftaran')
                ->assertSee('Belum ada pendaftaran')
                ->assertMissing('.card');
        });
    }
}
