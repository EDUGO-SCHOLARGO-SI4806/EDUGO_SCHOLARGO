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
class LampiranPrestasi002Test extends DuskTestCase
{
    use PendaftaranFr09, RecordsResult;

    public function test_tambah_lampiran_tanpa_judul_ditolak(): void
    {
        $this->runCase(
            'PBI #26',
            'TC.LampiranPrestasi.002',
            'Tambah lampiran prestasi tanpa mengisi judul',
            'Negative',
            function () {
                $budi = $this->mahasiswaDenganProfil();
                $beasiswa = $this->beasiswaDibuka();
                $sertifikat = $this->filePdf('sertifikat.pdf');

                $this->browse(function (Browser $browser) use ($budi, $beasiswa, $sertifikat) {
                    $pendaftaran = $this->isiFormulirDiBrowser($browser, $budi, $beasiswa);
                    $this->lengkapiDokumenWajib($pendaftaran);

                    $browser->visit(route('pendaftaran.lampiran.index', $pendaftaran))
                        ->attach('@input-lampiran', $sertifikat)
                        ->click('@tombol-tambah-lampiran')
                        ->waitFor('@error-judul')
                        ->assertSeeIn('@error-judul', 'Judul lampiran wajib diisi')
                        ->assertSee('Belum ada lampiran prestasi.');

                    $this->assertSame(0, LampiranPrestasi::where('pendaftaran_id', $pendaftaran->id)->count());

                    $this->shot($browser, 'PBI26_TC.LampiranPrestasi.002');
                });
            }
        );
    }
}
