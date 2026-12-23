<?php

namespace Tests\Browser;

use App\Models\User;
use Database\Seeders\AccountSeeder;
use Database\Seeders\BeasiswaSeeder;
use Database\Seeders\ScholarshipRegistrationSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class DashboardMahasiswaTest2 extends DuskTestCase
{
    use DatabaseTruncation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AccountSeeder::class);
        $this->seed(BeasiswaSeeder::class);
        $this->seed(ScholarshipRegistrationSeeder::class);
    }

    // TC.DashMhs.001 - Positive
    public function test_dashmhs_001_lihat_ringkasan(): void
    {
        $student = User::where('email', 'budi@mahasiswa.test')->firstOrFail();

        $this->browse(function (Browser $browser) use ($student) {
            $browser->loginAs($student)
                ->visit('/beasiswa')
                ->clickLink('Dashboard')
                ->assertPathIs('/dashboard')
                ->assertSee('Dashboard Saya')
                ->assertSee('Halo, '.$student->name.'!')
                ->assertSee('Kelengkapan Profil')
                ->assertSee('Dokumen Utama')
                ->assertSee('Lengkapi profil')
                ->assertSee('Kelola dokumen')
                ->screenshot('TC.DashMhs.001-ringkasan')
                ->assertSee('Pendaftaran Saya')
                ->assertSee('Draft')
                ->assertSee('Diproses')
                ->assertSee('Diterima')
                ->assertSee('Ditolak')
                ->assertDontSee('Belum ada pendaftaran')
                ->screenshot('TC.DashMhs.001-pendaftaran');
        });
    }

    // TC.DashMhs.002 - Negative
    public function test_dashmhs_002_admin_ditolak(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                ->visit('/dashboard')
                ->assertSee('403')
                ->assertDontSee('Dashboard Saya')
                ->assertDontSee('Pendaftaran Saya')
                ->screenshot('TC.DashMhs.002-403');
        });
    }
}