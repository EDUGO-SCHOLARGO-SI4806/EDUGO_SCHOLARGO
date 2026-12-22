<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Database\Seeders\AccountSeeder;
use Database\Seeders\BeasiswaSeeder;
use Database\Seeders\PemilikBeasiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PemilikBeasiswaSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed([AccountSeeder::class, BeasiswaSeeder::class]);
    }

    public function test_satu_penyelenggara_memegang_satu_beasiswa(): void
    {
        $pemilik = Beasiswa::orderBy('id')->pluck('user_id', 'id');
        $this->assertCount(10, $pemilik);
        $this->assertCount(10, $pemilik->filter()->unique());
        $this->assertEquals($pemilik, Scholarship::orderBy('id')->pluck('user_id', 'id'));

        $jumlahAkun = User::count();
        $this->seed(PemilikBeasiswaSeeder::class);
        $this->assertEquals($pemilik, Beasiswa::orderBy('id')->pluck('user_id', 'id'));
        $this->assertSame($jumlahAkun, User::count());
    }

    public function test_membagi_ulang_milik_akun_demo_tanpa_menyentuh_beasiswa_buatan_sendiri(): void
    {
        $rina = User::where('email', 'penyelenggara.baru@scholargo.test')->firstOrFail();
        Beasiswa::get()->each->update(['user_id' => $rina->id]);
        $buatan = Beasiswa::factory()->create(['nama' => 'Beasiswa Buatan Rina', 'user_id' => $rina->id]);

        $this->seed(PemilikBeasiswaSeeder::class);

        $this->assertSame([$buatan->id], Beasiswa::where('user_id', $rina->id)->pluck('id')->all());
        $this->assertCount(11, Beasiswa::pluck('user_id')->unique());
    }

    public function test_pendaftar_hanya_terlihat_oleh_pemilik_beasiswa(): void
    {
        $global = User::where('email', 'global@penyelenggara.test')->firstOrFail();
        $green = User::where('email', 'green@penyelenggara.test')->firstOrFail();
        $mahasiswa = User::where('email', 'citra@mahasiswa.test')->firstOrFail();
        ScholarshipApplication::create([
            'user_id' => $mahasiswa->id,
            'scholarship_id' => Beasiswa::where('user_id', $global->id)->value('id'),
            'status' => ScholarshipApplication::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        $this->actingAs($global)->get(route('applicants.index'))->assertOk()->assertSee('Citra Lestari');
        $this->actingAs($green)->get(route('applicants.index'))->assertOk()->assertDontSee('Citra Lestari');
    }
}
