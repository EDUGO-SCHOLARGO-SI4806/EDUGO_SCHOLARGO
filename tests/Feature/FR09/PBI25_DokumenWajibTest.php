<?php

namespace Tests\Feature\FR09;

use App\Models\DokumenPendaftaran;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Models\RequiredDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MembuatPendaftaranFr09;
use Tests\TestCase;

/**
 * FR-09 / PBI #25 - Unggah dokumen wajib + validasi PDF/JPG maks. 2 MB (langkah 2).
 */
class PBI25_DokumenWajibTest extends TestCase
{
    use MembuatPendaftaranFr09, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_setelah_isi_formulir_mahasiswa_masuk_ke_halaman_dokumen_wajib(): void
    {
        $budi = $this->mahasiswa();
        $beasiswa = $this->beasiswaDibuka();

        $this->actingAs($budi)
            ->post(route('student.applications.review', $beasiswa), $this->dataFormulir())
            ->assertRedirectContains('/dokumen');

        $pendaftaran = Pendaftaran::firstOrFail();

        $this->actingAs($budi)->get(route('pendaftaran.dokumen.index', $pendaftaran))
            ->assertOk()
            ->assertSee('dusk="langkah-pendaftaran"', false)
            ->assertSeeInOrder(['Kartu Tanda Mahasiswa (KTM)', 'Motivation Letter / Esai', 'Transkrip Nilai', 'Surat Rekomendasi'])
            ->assertSee('Format yang diterima: PDF atau JPG, ukuran maksimal 2 MB per file.')
            ->assertSee('dusk="lanjut-lampiran-nonaktif"', false);
    }

    public function test_dokumen_pdf_dan_jpg_valid_tersimpan_privat(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        [$ktm, $esai] = $pendaftaran->beasiswa->dokumenPersyaratan;

        $this->actingAs($budi)->post(route('pendaftaran.dokumen.store', $pendaftaran), [
            'dokumen_persyaratan_id' => $ktm->id,
            'dokumen' => UploadedFile::fake()->create('ktm.pdf', 300, 'application/pdf'),
        ])->assertRedirect(route('pendaftaran.dokumen.index', $pendaftaran))
            ->assertSessionHas('success', 'Dokumen Kartu Tanda Mahasiswa (KTM) berhasil diunggah.');

        $this->actingAs($budi)->post(route('pendaftaran.dokumen.store', $pendaftaran), [
            'dokumen_persyaratan_id' => $esai->id,
            'dokumen' => UploadedFile::fake()->image('esai.jpg'),
        ])->assertSessionHasNoErrors();

        $this->assertSame(2, $pendaftaran->dokumen()->count());
        foreach (DokumenPendaftaran::all() as $dokumen) {
            $this->assertStringStartsWith("dokumen-pendaftaran/{$pendaftaran->id}/", $dokumen->path);
            Storage::disk('local')->assertExists($dokumen->path);
        }
    }

    public function test_format_selain_pdf_jpg_ditolak_dengan_pesan_jelas(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $ktm = $pendaftaran->beasiswa->dokumenPersyaratan->first();

        $this->actingAs($budi)->post(route('pendaftaran.dokumen.store', $pendaftaran), [
            'dokumen_persyaratan_id' => $ktm->id,
            'dokumen' => UploadedFile::fake()->create('ktm.png', 50, 'image/png'),
        ])->assertSessionHasErrors(['dokumen' => 'Format file harus PDF atau JPG.']);

        $this->assertSame(0, $pendaftaran->dokumen()->count());
    }

    public function test_file_lebih_dari_2_mb_ditolak(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $ktm = $pendaftaran->beasiswa->dokumenPersyaratan->first();

        $this->actingAs($budi)->post(route('pendaftaran.dokumen.store', $pendaftaran), [
            'dokumen_persyaratan_id' => $ktm->id,
            'dokumen' => UploadedFile::fake()->create('ktm.pdf', 2049, 'application/pdf'),
        ])->assertSessionHasErrors(['dokumen' => 'Ukuran file maksimal 2 MB. File yang kamu pilih terlalu besar.']);

        $this->assertSame(0, $pendaftaran->dokumen()->count());
    }

    public function test_unggah_tanpa_memilih_file_ditolak(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());

        $this->actingAs($budi)->post(route('pendaftaran.dokumen.store', $pendaftaran), [
            'dokumen_persyaratan_id' => $pendaftaran->beasiswa->dokumenPersyaratan->first()->id,
        ])->assertSessionHasErrors(['dokumen' => 'Silakan pilih file dokumen terlebih dahulu.']);
    }

    public function test_dokumen_bisa_diganti_sebelum_dikirim(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);
        $dokumen = $pendaftaran->dokumen()->first();

        $this->actingAs($budi)->put(route('pendaftaran.dokumen.update', [$pendaftaran, $dokumen]), [
            'dokumen' => UploadedFile::fake()->create('ktm-baru.pdf', 80, 'application/pdf'),
        ])->assertSessionHas('success');

        $dokumen->refresh();
        $this->assertSame(2, $dokumen->versi);
        $this->assertSame('ktm-baru.pdf', $dokumen->nama_file_asli);
    }

    public function test_tombol_lanjut_aktif_setelah_semua_dokumen_wajib_lengkap(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());

        // Belum lengkap: langkah 3 belum bisa dibuka.
        $this->actingAs($budi)->get(route('pendaftaran.lampiran.index', $pendaftaran))
            ->assertRedirect(route('pendaftaran.dokumen.index', $pendaftaran));

        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);

        $this->actingAs($budi)->get(route('pendaftaran.dokumen.index', $pendaftaran))
            ->assertSee('Semua dokumen wajib sudah lengkap.')
            ->assertSee('dusk="lanjut-lampiran"', false)
            ->assertSee(route('pendaftaran.lampiran.index', $pendaftaran), false);
    }

    public function test_daftar_dokumen_dari_admin_dipakai_kalau_sudah_diatur(): void
    {
        $budi = $this->mahasiswa();
        $beasiswa = $this->beasiswaDibuka('Beasiswa Djarum Plus 2026');
        RequiredDocument::create([
            'scholarship_id' => $beasiswa->id,
            'document_name' => 'Kartu Keluarga',
            'description' => 'Scan KK terbaru.',
            'file_format' => 'PDF',
            'is_mandatory' => true,
        ]);

        $pendaftaran = $this->isiFormulir($budi, $beasiswa);

        $this->assertSame(['Kartu Keluarga'], $pendaftaran->beasiswa->dokumenPersyaratan->pluck('nama_dokumen')->all());
    }

    public function test_mahasiswa_lain_tidak_bisa_membuka_dokumen_orang_lain(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());

        $this->actingAs($this->mahasiswa('Siti Aminah'))
            ->get(route('pendaftaran.dokumen.index', $pendaftaran))
            ->assertForbidden();
    }
}
