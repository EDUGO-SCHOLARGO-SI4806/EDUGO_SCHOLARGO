<?php
// PBI 36 Membatalkan Pendaftaran Beasiswa
namespace Tests\Browser;

use App\Models\Beasiswa;
use App\Models\Pendaftaran;
use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class BatalPendaftaranTest extends DuskTestCase
{
    // ambil pendaftaran Budi berdasarkan nama beasiswa
    private function pendaftaranBudi(string $namaBeasiswa): Pendaftaran
    {
        $budi = User::where('email', 'budi@mahasiswa.test')->first();
        $beasiswa = Beasiswa::where('nama', $namaBeasiswa)->first();

        return Pendaftaran::where('user_id', $budi->id)->where('beasiswa_id', $beasiswa->id)->first();
    }

    public function test_batalPendaftaranPositive(): void
    {
        $pendaftaran = $this->pendaftaranBudi('Future Innovators Scholarship');
        $pendaftaran->update(['status' => 'menunggu_verifikasi']); // pastikan belum diverifikasi

        $this->browse(function (Browser $browser) use ($pendaftaran) {
            $browser->loginAs($pendaftaran->user)
                ->visit('/pendaftaran/' . $pendaftaran->id)
                ->assertSee('Menunggu Verifikasi')
                ->click('#btn-buka-batal')
                ->waitForText('Batalkan pendaftaran ini?')
                ->type('alasan_pembatalan', 'Sudah diterima di beasiswa lain')
                ->screenshot('PBI36_Positive_Popup')
                ->press('Ya, Batalkan')
                ->waitForText('Pendaftaran berhasil dibatalkan.')
                ->assertSee('Dibatalkan')
                ->assertSee('Sudah diterima di beasiswa lain');
        });

        // kembalikan data supaya test bisa dijalankan ulang
        $pendaftaran->refresh()->update(['status' => 'menunggu_verifikasi', 'dibatalkan_pada' => null, 'alasan_pembatalan' => null]);
    }

    public function test_batalPendaftaranNegative(): void
    {
        $pendaftaran = $this->pendaftaranBudi('Beasiswa Pendidikan Merdeka'); // status Dalam Seleksi

        $this->browse(function (Browser $browser) use ($pendaftaran) {
            $browser->loginAs($pendaftaran->user)
                ->visit('/pendaftaran/' . $pendaftaran->id)
                ->assertSee('Dalam Seleksi')
                ->assertSee('Pendaftaran yang sudah diverifikasi tidak dapat dibatalkan.')
                ->assertMissing('#btn-buka-batal');
        });
    }
}
