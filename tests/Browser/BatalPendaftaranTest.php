<?php
// PBI 36 Membatalkan Pendaftaran Beasiswa
namespace Tests\Browser;

use App\Models\Beasiswa;
use App\Models\Pendaftaran;
use App\Models\ScholarshipApplication;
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
        $pendaftaran->update(['status' => 'menunggu_verifikasi']); // make sure blm diverifikasi (menunggu verfi)

        $this->browse(function (Browser $browser) use ($pendaftaran) {
            $browser->loginAs($pendaftaran->user)
                ->visit('/pendaftaranku')
                ->assertSee('Daftar Pendaftaran Saya')
                ->assertSee('Future Innovators Scholarship')
                ->click('.js-buka-batal[data-nama="Future Innovators Scholarship"]') //tombol Batalkan
                ->waitForText('Batalkan pendaftaran ini?')
                ->type('alasan_pembatalan', 'Sudah diterima di beasiswa lain')
                ->screenshot('PBI36_Positive_Popup')
                ->press('Ya, Batalkan')
                ->waitForText('berhasil dibatalkan')
                ->pause(700)
                ->assertSee('Dibatalkan');
        });

        // kembalikan data supaya test bisa dijalankan ulang
        $pendaftaran->refresh()->update(['status' => 'menunggu_verifikasi', 'dibatalkan_pada' => null, 'alasan_pembatalan' => null]);
    }

    public function test_batalPendaftaranNegative(): void
    {
        $budi = User::where('email', 'budi@mahasiswa.test')->first();
        $beasiswa = Beasiswa::where('nama', 'Beasiswa Pendidikan Merdeka')->first();

        // pendaftaran yang udh d verifikasi penyelenggara
        $application = ScholarshipApplication::updateOrCreate(
            ['user_id' => $budi->id, 'scholarship_id' => $beasiswa->id],
            ['status' => 'verified', 'submitted_at' => now()]
        );

        $this->browse(function (Browser $browser) use ($budi) {
            $browser->loginAs($budi)
                ->visit('/pendaftaranku')
                ->assertSee('Daftar Pendaftaran Saya')
                ->assertSee('Beasiswa Pendidikan Merdeka')
                ->assertSee('Dalam Seleksi')
                // tombol Batalkan tidak ada untuk kartu ini, hanya Lihat Detail
                ->assertScript("[...document.querySelectorAll('.js-buka-batal')].some(b => b.dataset.nama === 'Beasiswa Pendidikan Merdeka')", false);
        });

        // hapus lagi data test supaya bisa dijalankan ulang
        $application->delete();
    }
}
