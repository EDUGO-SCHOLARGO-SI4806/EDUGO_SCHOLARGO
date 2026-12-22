<?php
// PBI 35 Melihat Jadwal Tahapan Seleksi Beasiswa
namespace Tests\Browser;

use App\Models\Pendaftaran;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class JadwalSeleksiTest extends DuskTestCase
{
    public function test_jadwalSeleksiPositive(): void
    {
        $budi = User::where('email', 'budi@mahasiswa.test')->first();
        $pendaftaran = Pendaftaran::where('user_id', $budi->id)->first();

        $this->browse(function (Browser $browser) use ($budi, $pendaftaran) {
            $browser->loginAs($budi)
                ->visit('/pendaftaran/' . $pendaftaran->id)
                ->clickLink('Jadwal & Progres Seleksi')
                ->assertQueryStringHas('tab', 'jadwal')
                ->assertSee('Jadwal & Progres Seleksi')
                ->assertPresent('.progres li')
                ->assertSee('Pengumuman Akhir');
        });
    }

    public function test_jadwalSeleksiNegative(): void
    {
        // Budi buka detail pendaftaran pny Citra
        $budi = User::where('email', 'budi@mahasiswa.test')->first();
        $citra = User::where('email', 'citra@mahasiswa.test')->first();
        $punyaCitra = Pendaftaran::where('user_id', $citra->id)->first();

        $this->browse(function (Browser $browser) use ($budi, $punyaCitra) {
            $browser->loginAs($budi)
                ->visit('/pendaftaran/' . $punyaCitra->id . '?tab=jadwal')
                ->assertSee('404')
                ->assertDontSee('Jadwal & Progres Seleksi');
        });
    }
}
