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
class DokumenTerkirim002Test extends DuskTestCase
{
    use PendaftaranFr09, RecordsResult;

    public function test_dokumen_yang_sudah_diverifikasi_tidak_bisa_diganti(): void
    {
        $this->runCase(
            'PBI #27',
            'TC.DokumenTerkirim.002',
            'Mengganti dokumen yang sudah diverifikasi admin',
            'Negative',
            function () {
                $budi = $this->mahasiswaDenganProfil();
                $beasiswa = $this->beasiswaDibuka();
                $pendaftaran = $this->pendaftaranTerkirim($budi, $beasiswa);
                $ktm = $pendaftaran->beasiswa->dokumenPersyaratan->first();

                // Admin sudah memverifikasi KTM.
                DokumenPendaftaran::where('pendaftaran_id', $pendaftaran->id)
                    ->where('dokumen_persyaratan_id', $ktm->id)
                    ->update(['status_verifikasi' => DokumenPendaftaran::STATUS_VALID]);

                $this->browse(function (Browser $browser) use ($budi, $pendaftaran, $ktm) {
                    $browser->loginAs($budi)
                        ->visit(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))
                        ->assertSeeIn("@status-verifikasi-{$ktm->id}", 'Valid')
                        ->click("@buka-dokumen-{$ktm->id}")
                        ->waitFor("@modal-dokumen-{$ktm->id}")
                        // Popup tetap bisa melihat dokumen, tapi tidak ada form ganti.
                        ->assertAttributeContains("@pratinjau-{$ktm->id}", 'src', "/pendaftaran/{$pendaftaran->id}/dokumen/")
                        ->assertMissing("@form-ganti-{$ktm->id}")
                        ->assertSeeIn("@terkunci-{$ktm->id}", 'sudah diverifikasi admin (valid), jadi tidak bisa diganti lagi');

                    $this->shot($browser, 'PBI27_TC.DokumenTerkirim.002');
                });

                $dokumen = DokumenPendaftaran::where('pendaftaran_id', $pendaftaran->id)
                    ->where('dokumen_persyaratan_id', $ktm->id)->firstOrFail();
                $this->assertSame(1, $dokumen->versi);
            }
        );
    }
}
