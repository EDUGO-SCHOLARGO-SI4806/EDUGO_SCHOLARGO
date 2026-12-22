<?php
// PBI 35 (sisi penyelenggara) Mengatur Jadwal Tahapan Seleksi
namespace Tests\Browser;

use App\Models\Beasiswa;
use App\Models\TahapanSeleksi;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class JadwalSeleksiPenyelenggaraTest extends DuskTestCase
{
    public function test_aturJadwalSeleksiPositive(): void
    {
        $penyelenggara = User::where('email', 'green@penyelenggara.test')->first();
        $beasiswa = Beasiswa::where('nama', 'Beasiswa Green Generation')->first();

        $this->browse(function (Browser $browser) use ($penyelenggara, $beasiswa) {
            $browser->loginAs($penyelenggara)
                ->visit('/admin/jadwal-seleksi/' . $beasiswa->id)
                ->assertSee('Jadwal & Tahapan Seleksi')
                ->type('urutan', '9')
                ->type('nama', 'Presentasi Proyek Lingkungan')
                ->value('input[name=tanggal_mulai]', '2027-02-10')
                ->value('input[name=waktu_mulai]', '09:00')
                ->value('input[name=waktu_selesai]', '11:00')
                ->type('keterangan', 'Daring via Zoom')
                ->press('Tambah Tahapan')
                ->waitForText('Tahapan seleksi berhasil ditambahkan.')
                ->assertSee('Presentasi Proyek Lingkungan')
                ->assertSee('10 Februari 2027 · 09.00–11.00 WIB · Daring via Zoom');
        });

        // hapus lagi data test supaya bisa dijalankan ulang
        TahapanSeleksi::where('beasiswa_id', $beasiswa->id)->where('urutan', 9)->delete();
    }

    public function test_aturJadwalSeleksiNegative(): void
    {
        $penyelenggara = User::where('email', 'green@penyelenggara.test')->first();
        $beasiswa = Beasiswa::where('nama', 'Beasiswa Green Generation')->first();

        $this->browse(function (Browser $browser) use ($penyelenggara, $beasiswa) {
            $browser->loginAs($penyelenggara)
                ->visit('/admin/jadwal-seleksi/' . $beasiswa->id)
                ->type('urutan', '9')
                ->type('nama', 'Presentasi Proyek Lingkungan')
                ->value('input[name=tanggal_mulai]', '2027-02-10')
                ->value('input[name=tanggal_selesai]', '2027-02-01') // sebelum tanggal mulai
                ->press('Tambah Tahapan')
                ->waitForText('Tanggal selesai tidak boleh sebelum tanggal mulai.');
        });

        $this->assertFalse(TahapanSeleksi::where('beasiswa_id', $beasiswa->id)->where('urutan', 9)->exists());
    }
}
