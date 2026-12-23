<?php
// PBI 35 Melihat Jadwal Tahapan Seleksi Beasiswa
namespace Tests\Browser;

use App\Models\Beasiswa;
use App\Models\Pendaftaran;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class JadwalSeleksiTest extends DuskTestCase
{
    public function test_jadwalSeleksiPositive(): void
    {
        $budi = User::where('email', 'budi@mahasiswa.test')->first();
        $beasiswa = Beasiswa::where('nama', 'Beasiswa Pendidikan Merdeka')->first();

        // pendaftaran budi yang sedang Dalam Seleksi (tampil paling atas di Pendaftaranku)
        $application = ScholarshipApplication::updateOrCreate(
            ['user_id' => $budi->id, 'scholarship_id' => $beasiswa->id],
            ['status' => 'verified', 'submitted_at' => now()]
        );

        $this->browse(function (Browser $browser) use ($budi) {
            $browser->loginAs($budi)
                ->visit('/pendaftaranku')
                ->clickLink('Lihat Detail')
                ->assertSee('Beasiswa Pendidikan Merdeka')
                ->clickLink('Lihat Jadwal Seleksi')
                ->assertQueryStringHas('tab', 'jadwal')
                ->assertSee('Jadwal & Progres Seleksi')
                ->assertPresent('.progres li')
                ->assertSee('Pengumuman Akhir');
        });

        // hapus lagi data test supaya bisa dijalankan ulang
        $application->delete();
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
