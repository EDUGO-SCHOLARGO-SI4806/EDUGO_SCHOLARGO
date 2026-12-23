<?php

namespace Tests\Browser\PBI26;

use App\Models\LampiranPrestasi;
use Laravel\Dusk\Browser;
use Tests\Browser\Support\PendaftaranFr09;
use Tests\Browser\Support\RecordsResult;
use Tests\DuskTestCase;

/**
 * FR-09 / PBI #26 - Upload lampiran prestasi opsional (Salsabila)
 */
class LampiranPrestasi001Test extends DuskTestCase
{
    use PendaftaranFr09, RecordsResult;

    public function test_tambah_lampiran_prestasi_dengan_keterangan(): void
    {
        $this->runCase(
            'PBI #26',
            'TC.LampiranPrestasi.001',
            'Tambah lampiran prestasi beserta judul dan keterangannya',
            'Positive',
            function () {
                $budi = $this->mahasiswaDenganProfil();
                $beasiswa = $this->beasiswaDibuka();
                $sertifikat = $this->filePdf('sertifikat-lkti.pdf');

                $this->browse(function (Browser $browser) use ($budi, $beasiswa, $sertifikat) {
                    $pendaftaran = $this->isiFormulirDiBrowser($browser, $budi, $beasiswa);
                    $this->lengkapiDokumenWajib($pendaftaran);

                    $browser->refresh()
                        ->click('@lanjut-lampiran')
                        ->waitFor('@form-lampiran')
                        ->assertSee('Belum ada lampiran prestasi.')
                        ->type('@input-judul', 'Juara 1 Lomba Karya Tulis Ilmiah 2025')
                        ->type('@input-keterangan', 'Tingkat nasional, diselenggarakan Kemendikbud')
                        ->attach('@input-lampiran', $sertifikat)
                        ->click('@tombol-tambah-lampiran')
                        ->waitForText('berhasil ditambahkan')
                        ->assertSee('Juara 1 Lomba Karya Tulis Ilmiah 2025')
                        ->assertSee('Tingkat nasional, diselenggarakan Kemendikbud')
                        ->assertSee('sertifikat-lkti.pdf')
                        ->assertSeeIn('@jumlah-lampiran', '1 dari 5')
                        ->assertPresent('@lanjut-tinjau');

                    $this->assertSame(1, LampiranPrestasi::where('pendaftaran_id', $pendaftaran->id)->count());

                    $this->shot($browser, 'PBI26_TC.LampiranPrestasi.001');
                });
            }
        );
    }
}
