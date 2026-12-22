<?php

namespace Tests\Feature\FR09;

use App\Models\DokumenPendaftaran;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MembuatPendaftaranFr09;
use Tests\TestCase;

/**
 * FR-09 / PBI #27 - Melihat dan mengganti dokumen yang sudah diunggah,
 * setelah pendaftaran dikirim dan sebelum admin memverifikasi.
 */
class PBI27_DokumenTerkirimTest extends TestCase
{
    use MembuatPendaftaranFr09, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    /** @return array{0: User, 1: Scholarship, 2: Pendaftaran} */
    private function pendaftaranTerkirim(): array
    {
        $budi = $this->mahasiswa();
        $beasiswa = $this->beasiswaDibuka();
        $pendaftaran = $this->isiFormulir($budi, $beasiswa);
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);
        $this->kirimPendaftaran($budi, $beasiswa);

        return [$budi, $beasiswa, $pendaftaran->fresh()];
    }

    public function test_alur_lengkap_kirim_lalu_buka_halaman_dokumen_yang_dikirim(): void
    {
        [$budi, $beasiswa, $pendaftaran] = $this->pendaftaranTerkirim();

        $this->assertSame(Pendaftaran::STATUS_DIKIRIM, $pendaftaran->status);
        $this->assertNotNull($pendaftaran->tanggal_kirim);
        $this->assertTrue(ScholarshipApplication::where('status', ScholarshipApplication::STATUS_SUBMITTED)->exists());

        $this->actingAs($budi)->get(route('student.scholarships.show', $beasiswa))
            ->assertSee('Lihat Dokumen Pendaftaran');

        $this->actingAs($budi)->get(route('pendaftaran.dokumen.dari-beasiswa', $beasiswa))
            ->assertRedirect(route('pendaftaran.dokumen-terkirim.index', $pendaftaran));

        $this->actingAs($budi)->get(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))
            ->assertOk()
            ->assertSee('Dokumen yang Dikirim')
            ->assertSee('Diserahkan')
            ->assertSee('Menunggu verifikasi')
            ->assertSee('dusk="buka-dokumen-', false)
            ->assertSee('dusk="modal-dokumen-', false)
            ->assertSee('dusk="info-bisa-ganti"', false)
            ->assertSee('dusk="form-ganti-', false);
    }

    public function test_dokumen_bisa_diganti_setelah_dikirim_sebelum_diverifikasi(): void
    {
        [$budi, , $pendaftaran] = $this->pendaftaranTerkirim();
        $dokumen = $pendaftaran->dokumen()->first();
        $pathLama = $dokumen->path;

        $this->actingAs($budi)->put(route('pendaftaran.dokumen-terkirim.update', [$pendaftaran, $dokumen]), [
            'dokumen_persyaratan_id' => $dokumen->dokumen_persyaratan_id,
            'dokumen' => UploadedFile::fake()->create('ktm-perbaikan.pdf', 150, 'application/pdf'),
        ])->assertRedirect(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))
            ->assertSessionHas('success', 'Dokumen Kartu Tanda Mahasiswa (KTM) berhasil diganti. Status kembali menunggu verifikasi admin.');

        $dokumen->refresh();
        $this->assertSame('ktm-perbaikan.pdf', $dokumen->nama_file_asli);
        $this->assertSame(2, $dokumen->versi);
        $this->assertSame(DokumenPendaftaran::STATUS_MENUNGGU, $dokumen->status_verifikasi);
        Storage::disk('local')->assertExists($dokumen->path);
        Storage::disk('local')->assertMissing($pathLama);
    }

    public function test_dokumen_yang_sudah_diverifikasi_admin_tidak_bisa_diganti(): void
    {
        [$budi, , $pendaftaran] = $this->pendaftaranTerkirim();
        $ktm = $pendaftaran->dokumen()->first();
        $ktm->update(['status_verifikasi' => DokumenPendaftaran::STATUS_VALID]);

        $this->actingAs($budi)->get(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))
            ->assertSee("dusk=\"terkunci-{$ktm->dokumen_persyaratan_id}\"", false)
            ->assertDontSee("dusk=\"form-ganti-{$ktm->dokumen_persyaratan_id}\"", false)
            ->assertSee('Dokumen ini sudah diverifikasi admin (valid), jadi tidak bisa diganti lagi.');

        $this->actingAs($budi)->put(route('pendaftaran.dokumen-terkirim.update', [$pendaftaran, $ktm]), [
            'dokumen' => UploadedFile::fake()->create('ktm-lagi.pdf', 80, 'application/pdf'),
        ])->assertSessionHas('error', 'Dokumen ini sudah diverifikasi admin (valid), jadi tidak bisa diganti lagi.');

        $this->assertSame(1, $ktm->fresh()->versi);
    }

    public function test_semua_dokumen_terkunci_kalau_pendaftaran_sudah_diproses_admin(): void
    {
        [$budi, , $pendaftaran] = $this->pendaftaranTerkirim();
        $pendaftaran->update(['status' => Pendaftaran::STATUS_DIVERIFIKASI]);

        $this->actingAs($budi)->get(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))
            ->assertSee('dusk="info-semua-terkunci"', false)
            ->assertDontSee('dusk="form-ganti-', false);
    }

    public function test_file_pengganti_tetap_divalidasi(): void
    {
        [$budi, , $pendaftaran] = $this->pendaftaranTerkirim();
        $dokumen = $pendaftaran->dokumen()->first();

        $this->actingAs($budi)->put(route('pendaftaran.dokumen-terkirim.update', [$pendaftaran, $dokumen]), [
            'dokumen' => UploadedFile::fake()->create('ktm.png', 50, 'image/png'),
        ])->assertSessionHasErrors(['dokumen' => 'Format file harus PDF atau JPG.']);

        $this->assertSame(1, $dokumen->fresh()->versi);
    }

    public function test_sebelum_dan_sesudah_dikirim_halamannya_terpisah(): void
    {
        $budi = $this->mahasiswa();
        $beasiswa = $this->beasiswaDibuka();
        $pendaftaran = $this->isiFormulir($budi, $beasiswa);

        // Belum dikirim: halaman ganti diarahkan ke langkah Dokumen Wajib (PBI #25).
        $this->actingAs($budi)->get(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))
            ->assertRedirect(route('pendaftaran.dokumen.index', $pendaftaran));

        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);
        $this->kirimPendaftaran($budi, $beasiswa);

        // Sudah dikirim: halaman Dokumen Wajib diarahkan ke Dokumen yang Dikirim (PBI #27).
        $this->actingAs($budi)->get(route('pendaftaran.dokumen.index', $pendaftaran))
            ->assertRedirect(route('pendaftaran.dokumen-terkirim.index', $pendaftaran));

        $dokumen = $pendaftaran->dokumen()->first();
        $this->actingAs($budi)->put(route('pendaftaran.dokumen.update', [$pendaftaran, $dokumen]), [
            'dokumen' => UploadedFile::fake()->create('lewat-25.pdf', 40, 'application/pdf'),
        ])->assertRedirect(route('pendaftaran.dokumen-terkirim.index', $pendaftaran));

        $this->assertSame(1, $dokumen->fresh()->versi);
    }

    public function test_mahasiswa_lain_tidak_bisa_mengganti_dokumen_orang_lain(): void
    {
        [, , $pendaftaran] = $this->pendaftaranTerkirim();
        $dokumen = $pendaftaran->dokumen()->first();
        $siti = $this->mahasiswa('Siti Aminah');

        $this->actingAs($siti)->get(route('pendaftaran.dokumen-terkirim.index', $pendaftaran))->assertForbidden();
        $this->actingAs($siti)->put(route('pendaftaran.dokumen-terkirim.update', [$pendaftaran, $dokumen]), [
            'dokumen' => UploadedFile::fake()->create('palsu.pdf', 40, 'application/pdf'),
        ])->assertForbidden();
    }
}
