<?php

namespace Tests\Browser;

use App\Models\User;
use Database\Seeders\AccountSeeder;
use Database\Seeders\BeasiswaSeeder;
use Database\Seeders\ScholarshipRegistrationSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DashboardAdminTest extends DuskTestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccountSeeder::class);
        $this->seed(BeasiswaSeeder::class);
        $this->seed(ScholarshipRegistrationSeeder::class);
    }

    // TC.DashAdmin.001 - Positive
    public function test_dashadmin_001_lihat_ringkasan(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/admin/accounts')
                ->clickLink('Dashboard')
                ->assertPathIs('/admin/dashboard')
                ->assertSee('Dashboard Pendaftar')
                ->assertSee('TOTAL PENDAFTAR')
                ->assertSee('DRAFT')
                ->assertSee('DIPROSES')
                ->assertSee('DITERIMA')
                ->assertSee('DITOLAK')
                ->screenshot('TC.DashAdmin.001-kartu')
                ->assertSee('Pendaftar per Beasiswa')
                ->assertSee('KOMPOSISI')
                ->assertDontSee('Belum ada data pendaftaran.')
                ->screenshot('TC.DashAdmin.001-tabel')
                ->clickLink('Laporan Lengkap')
                ->assertPathIs('/admin/reports')
                ->assertSee('Statistik dan Laporan Pendaftaran');
        });
    }

    // TC.DashAdmin.002 - Negative
    public function test_dashadmin_002_mahasiswa_ditolak(): void
    {
        $student = User::where('email', 'budi@mahasiswa.test')->firstOrFail();

        $this->browse(function (Browser $browser) use ($student) {
            $browser->loginAs($student)
                ->visit('/admin/dashboard')
                ->assertSee('403')
                ->assertDontSee('TOTAL PENDAFTAR')
                ->assertDontSee('Pendaftar per Beasiswa')
                ->screenshot('TC.DashAdmin.002-403');
        });
    }
}