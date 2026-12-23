<?php

namespace Tests\Browser;

use App\Models\Beasiswa;
use App\Models\User;
use Database\Seeders\AccountSeeder;
use Database\Seeders\BeasiswaSeeder;
use Database\Seeders\ScholarshipRegistrationSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LaporanTest extends DuskTestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccountSeeder::class);
        $this->seed(BeasiswaSeeder::class);
        $this->seed(ScholarshipRegistrationSeeder::class);
    }

    // TC.Laporan.001 - Positive
    public function test_laporan_001_filter_dan_ekspor(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $beasiswa = Beasiswa::orderBy('id')->firstOrFail();

        $this->browse(function (Browser $browser) use ($admin, $beasiswa) {
            $browser->loginAs($admin)
                ->visit('/admin/dashboard')
                ->clickLink('Laporan Pendaftaran')
                ->assertPathIs('/admin/reports')
                ->assertSee('Statistik dan Laporan Pendaftaran')
                ->assertSee('TOTAL PENDAFTAR')
                ->assertSee('TINGKAT PENERIMAAN')
                ->assertSee('Sebaran per Status')
                ->assertSee('Rekap per Beasiswa')
                ->assertSee('Laporan Detail Pendaftar')
                ->screenshot('TC.Laporan.001-halaman')
                ->select('beasiswa', (string) $beasiswa->id)
                ->select('status', 'diterima')
                ->press('Terapkan')
                ->assertQueryStringHas('status', 'diterima')
                ->assertSelected('status', 'diterima')
                ->assertSee('Reset')
                ->screenshot('TC.Laporan.001-filter')
                ->clickLink('Reset')
                ->assertPathIs('/admin/reports')
                ->assertQueryStringMissing('status')
                ->assertSee('Ekspor CSV')
                ->assertAttributeContains('a[href*="reports/export"]', 'href', 'reports/export')
                ->screenshot('TC.Laporan.001-ekspor');
        });
    }

    // TC.Laporan.002 - Negative
    public function test_laporan_002_tanggal_tidak_valid(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/reports')
                ->assertSee('Statistik dan Laporan Pendaftaran');

            // Isi tanggal lewat script agar tidak bergantung pada format tanggal browser
            $browser->script([
                "document.querySelector('input[name=dari]').value = '2026-12-31';",
                "document.querySelector('input[name=sampai]').value = '2026-12-01';",
            ]);

            $browser->press('Terapkan')
                ->assertPathIs('/admin/reports')
                ->assertSee('Tanggal akhir tidak boleh sebelum tanggal awal.')
                ->assertSee('TOTAL PENDAFTAR')
                ->assertDontSee('Belum ada data pendaftaran.')
                ->screenshot('TC.Laporan.002-validasi');
        });
    }
}