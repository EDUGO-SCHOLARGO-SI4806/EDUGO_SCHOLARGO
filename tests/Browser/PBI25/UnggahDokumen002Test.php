<?php

namespace Tests\Browser\PBI25;

use App\Models\DokumenPendaftaran;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\PendaftaranFr09;
use Tests\Browser\Support\RecordsResult;
use Tests\DuskTestCase;

/**
 * FR-09 / PBI #25 - Unggah dokumen wajib + validasi (Salsabila)
 */
class UnggahDokumen002Test extends DuskTestCase
{
    use PendaftaranFr09, RecordsResult;

    public function test_unggah_dokumen_format_png_ditolak(): void
    {
        $this->runCase(
            'PBI #25',
            'TC.UnggahDokumen.002',
            'Unggah dokumen berformat PNG (bukan PDF/JPG)',
            'Negative',
            function () {
                $budi = $this->mahasiswaDenganProfil();
                $beasiswa = $this->beasiswaDibuka();
                $png = $this->filePng('ktm.png');

                $this->browse(function (Browser $browser) use ($budi, $beasiswa, $png) {
                    $pendaftaran = $this->isiFormulirDiBrowser($browser, $budi, $beasiswa);
                    $ktm = $pendaftaran->beasiswa->dokumenPersyaratan->first();

                    $browser->attach("@input-file-{$ktm->id}", $png)
                        ->click("@tombol-unggah-{$ktm->id}")
                        ->waitFor("@error-baris-{$ktm->id}")
                        ->assertSeeIn("@error-baris-{$ktm->id}", 'Format file harus PDF atau JPG.')
                        ->assertPresent("@form-unggah-{$ktm->id}")
                        ->assertPresent('@lanjut-lampiran-nonaktif');

                    $this->assertSame(0, DokumenPendaftaran::where('pendaftaran_id', $pendaftaran->id)->count());

                    $this->shot($browser, 'PBI25_TC.UnggahDokumen.002');
                });
            }
        );
    }
}
