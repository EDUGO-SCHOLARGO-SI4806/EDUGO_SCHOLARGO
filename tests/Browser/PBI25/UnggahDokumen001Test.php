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
class UnggahDokumen001Test extends DuskTestCase
{
    use PendaftaranFr09, RecordsResult;

    public function test_unggah_empat_dokumen_wajib_valid(): void
    {
        $this->runCase(
            'PBI #25',
            'TC.UnggahDokumen.001',
            'Unggah 4 dokumen wajib yang valid (PDF/JPG, maks. 2 MB)',
            'Positive',
            function () {
                $budi = $this->mahasiswaDenganProfil();
                $beasiswa = $this->beasiswaDibuka();
                $file = [
                    $this->fileJpg('ktm.jpg'),
                    $this->filePdf('motivation-letter.pdf'),
                    $this->filePdf('transkrip-nilai.pdf'),
                    $this->filePdf('surat-rekomendasi.pdf'),
                ];

                $this->browse(function (Browser $browser) use ($budi, $beasiswa, $file) {
                    $pendaftaran = $this->isiFormulirDiBrowser($browser, $budi, $beasiswa);

                    $browser->assertSee('Formulir sudah diisi. Sekarang unggah dokumen wajib.')
                        ->assertPresent('@lanjut-lampiran-nonaktif');

                    foreach ($pendaftaran->beasiswa->dokumenPersyaratan as $i => $jenis) {
                        $browser->attach("@input-file-{$jenis->id}", $file[$i])
                            ->click("@tombol-unggah-{$jenis->id}")
                            ->waitForText("Dokumen {$jenis->nama_dokumen} berhasil diunggah.")
                            ->assertSeeIn("@kartu-dokumen-{$jenis->id}", basename($file[$i]));
                    }

                    $browser->assertSeeIn('@ringkasan-dokumen', '4 dari 4')
                        ->assertSeeIn('@dokumen-lengkap', 'Semua dokumen wajib sudah lengkap.')
                        ->assertPresent('@lanjut-lampiran');

                    $this->assertSame(4, DokumenPendaftaran::where('pendaftaran_id', $pendaftaran->id)->count());

                    $this->shot($browser, 'PBI25_TC.UnggahDokumen.001');
                });
            }
        );
    }
}
