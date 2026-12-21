<?php

namespace Tests\Browser\PBI27;

use App\Models\DokumenPendaftaran;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\PendaftaranFr09;
use Tests\Browser\Support\RecordsResult;
use Tests\DuskTestCase;

/**
 * FR-09 / PBI #27 - Melihat dan mengganti dokumen yang sudah diunggah (Salsabila)
 */
class DokumenTerkirim001Test extends DuskTestCase
{
    use PendaftaranFr09, RecordsResult;

    public function test_lihat_dokumen_di_popup_lalu_ganti_sebelum_diverifikasi(): void
    {
        $this->runCase(
            'PBI #27',
            'TC.DokumenTerkirim.001',
            'Lihat dokumen yang dikirim lewat popup, lalu ganti file sebelum diverifikasi admin',
            'Positive',
            function () {
                $budi = $this->mahasiswaDenganProfil();
                $beasiswa = $this->beasiswaDibuka();
                $pendaftaran = $this->pendaftaranTerkirim($budi, $beasiswa);
                $ktm = $pendaftaran->beasiswa->dokumenPersyaratan->first();
                $ktmBaru = $this->filePdf('ktm-perbaikan.pdf');

                $this->browse(function (Browser $browser) use ($budi, $beasiswa, $pendaftaran, $ktm, $ktmBaru) {
                    $browser->loginAs($budi)
                        ->visit(route('student.scholarships.show', $beasiswa))
                        ->clickLink('Lihat Dokumen Pendaftaran')
                        ->waitFor('@ringkasan-pengumpulan')
                        ->assertPathIs("/pendaftaran/{$pendaftaran->id}/dokumen-terkirim")
                        ->assertSeeIn('@status-pengumpulan', 'Diserahkan')
                        ->assertSeeIn("@status-verifikasi-{$ktm->id}", 'Menunggu verifikasi')
                        // Klik file -> popup pratinjau terbuka dan memuat dokumennya.
                        ->click("@buka-dokumen-{$ktm->id}")
                        ->waitFor("@modal-dokumen-{$ktm->id}")
                        ->assertSeeIn("@modal-dokumen-{$ktm->id}", 'Kartu Tanda Mahasiswa (KTM)')
                        ->assertSeeIn("@modal-dokumen-{$ktm->id}", 'dokumen-1.pdf')
                        ->assertAttributeContains("@pratinjau-{$ktm->id}", 'src', "/pendaftaran/{$pendaftaran->id}/dokumen/");

                    $this->shot($browser, 'PBI27_TC.DokumenTerkirim.001-popup');

                    // Ganti file dari dalam popup.
                    $browser->attach("@input-ganti-{$ktm->id}", $ktmBaru)
                        ->click("@tombol-ganti-{$ktm->id}")
                        ->waitForText('berhasil diganti')
                        ->assertSeeIn("@nama-file-{$ktm->id}", 'ktm-perbaikan.pdf')
                        ->assertSeeIn("@info-file-{$ktm->id}", 'Versi 2')
                        ->assertSeeIn("@status-verifikasi-{$ktm->id}", 'Menunggu verifikasi');

                    $dokumen = DokumenPendaftaran::where('pendaftaran_id', $pendaftaran->id)
                        ->where('dokumen_persyaratan_id', $ktm->id)->firstOrFail();
                    $this->assertSame(2, $dokumen->versi);

                    $this->shot($browser, 'PBI27_TC.DokumenTerkirim.001');
                });
            }
        );
    }
}
