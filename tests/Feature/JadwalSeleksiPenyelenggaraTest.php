<?php
// PBI 35 (penyelenggara) Mengatur Jadwal Tahapan Seleksi
namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalSeleksiPenyelenggaraTest extends TestCase
{
    use RefreshDatabase;

    public function test_aturJadwalSeleksiPositive(): void
    {
        $penyelenggara = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $beasiswa = Beasiswa::factory()->create(['user_id' => $penyelenggara->id]);

        $this->actingAs($penyelenggara)
            ->post('/admin/jadwal-seleksi/' . $beasiswa->id, [
                'urutan' => 1,
                'nama' => 'Wawancara',
                'tanggal_mulai' => '2027-01-22',
            ])
            ->assertSessionHas('success', 'Tahapan seleksi berhasil ditambahkan.');

        $this->assertDatabaseHas('tahapan_seleksis', ['beasiswa_id' => $beasiswa->id, 'nama' => 'Wawancara']);
    }

    public function test_aturJadwalSeleksiNegative(): void
    {
        $penyelenggara = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $beasiswa = Beasiswa::factory()->create(['user_id' => $penyelenggara->id]);

        $this->actingAs($penyelenggara)
            ->post('/admin/jadwal-seleksi/' . $beasiswa->id, [
                'urutan' => 1,
                'nama' => 'Wawancara',
                'tanggal_mulai' => '2027-01-22',
                'tanggal_selesai' => '2027-01-01', // sebelum tanggal mulai
            ])
            ->assertSessionHasErrors('tanggal_selesai');

        $this->assertDatabaseCount('tahapan_seleksis', 0);
    }
}
