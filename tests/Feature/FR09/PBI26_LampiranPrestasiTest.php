<?php

namespace Tests\Feature\FR09;

use App\Models\LampiranPrestasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\MembuatPendaftaranFr09;
use Tests\TestCase;

/**
 * FR-09 / PBI #26 - Upload lampiran prestasi (opsional) beserta keterangannya (langkah 3).
 */
class PBI26_LampiranPrestasiTest extends TestCase
{
    use MembuatPendaftaranFr09, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_mahasiswa_menambahkan_lampiran_dengan_judul_dan_keterangan(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);

        $this->actingAs($budi)->get(route('pendaftaran.lampiran.index', $pendaftaran))
            ->assertOk()
            ->assertSee('Lampiran Prestasi')
            ->assertSee('Belum ada lampiran prestasi.')
            ->assertSee('dusk="lewati-lampiran"', false);

        $this->actingAs($budi)->post(route('pendaftaran.lampiran.store', $pendaftaran), [
            'judul' => 'Juara 1 Lomba Karya Tulis Ilmiah 2025',
            'keterangan' => 'Tingkat nasional, Kemendikbud',
            'lampiran' => UploadedFile::fake()->create('sertifikat-lkti.pdf', 400, 'application/pdf'),
        ])->assertRedirect(route('pendaftaran.lampiran.index', $pendaftaran))
            ->assertSessionHas('success');

        $lampiran = LampiranPrestasi::firstOrFail();
        $this->assertSame('Tingkat nasional, Kemendikbud', $lampiran->keterangan);
        Storage::disk('local')->assertExists($lampiran->path);

        $this->actingAs($budi)->get(route('pendaftaran.lampiran.index', $pendaftaran))
            ->assertSee('Juara 1 Lomba Karya Tulis Ilmiah 2025')
            ->assertSee('sertifikat-lkti.pdf')
            ->assertSee('dusk="lanjut-tinjau"', false);
    }

    public function test_judul_wajib_dan_format_file_divalidasi(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);

        $this->actingAs($budi)->post(route('pendaftaran.lampiran.store', $pendaftaran), [
            'judul' => '',
            'lampiran' => UploadedFile::fake()->create('sertifikat.docx', 50),
        ])->assertSessionHasErrors([
            'judul' => 'Judul lampiran wajib diisi, misalnya "Juara 1 Lomba Karya Tulis 2025".',
            'lampiran' => 'Format file harus PDF atau JPG.',
        ]);

        $this->actingAs($budi)->post(route('pendaftaran.lampiran.store', $pendaftaran), [
            'judul' => 'Sertifikat Organisasi',
            'lampiran' => UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf'),
        ])->assertSessionHasErrors(['lampiran' => 'Ukuran file maksimal 2 MB. File yang kamu pilih terlalu besar.']);

        $this->assertSame(0, LampiranPrestasi::count());
    }

    public function test_maksimal_lima_lampiran(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);

        for ($i = 1; $i <= 6; $i++) {
            $this->actingAs($budi)->post(route('pendaftaran.lampiran.store', $pendaftaran), [
                'judul' => "Sertifikat {$i}",
                'lampiran' => UploadedFile::fake()->image("sertifikat-{$i}.jpg"),
            ]);
        }

        $this->assertSame(5, LampiranPrestasi::count());
        $this->assertSame('Maksimal 5 lampiran prestasi. Hapus salah satu lampiran untuk menambah yang baru.', session('error'));
    }

    public function test_lampiran_bisa_dihapus_sebelum_dikirim(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);
        $this->actingAs($budi)->post(route('pendaftaran.lampiran.store', $pendaftaran), [
            'judul' => 'Ketua BEM 2025',
            'lampiran' => UploadedFile::fake()->create('sk-bem.pdf', 100, 'application/pdf'),
        ]);
        $lampiran = LampiranPrestasi::firstOrFail();

        $this->actingAs($budi)->delete(route('pendaftaran.lampiran.destroy', [$pendaftaran, $lampiran]))
            ->assertSessionHas('success', 'Lampiran "Ketua BEM 2025" berhasil dihapus.');

        $this->assertSame(0, LampiranPrestasi::count());
        Storage::disk('local')->assertMissing($lampiran->path);
    }

    public function test_langkah_lampiran_boleh_dilewati(): void
    {
        $budi = $this->mahasiswa();
        $pendaftaran = $this->isiFormulir($budi, $this->beasiswaDibuka());
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);

        // Tanpa lampiran tetap bisa lanjut ke Tinjau & Kirim.
        $this->actingAs($budi)->get(route('pendaftaran.lampiran.index', $pendaftaran))
            ->assertSee(route('student.applications.confirm', $pendaftaran->beasiswa->scholarship_id), false);
        $this->actingAs($budi)->get(route('student.applications.confirm', $pendaftaran->beasiswa->scholarship_id))
            ->assertOk()
            ->assertSee('Tidak ada lampiran (langkah ini dilewati).');
    }

    public function test_lampiran_terkunci_setelah_pendaftaran_dikirim(): void
    {
        $budi = $this->mahasiswa();
        $beasiswa = $this->beasiswaDibuka();
        $pendaftaran = $this->isiFormulir($budi, $beasiswa);
        $this->unggahSemuaDokumenWajib($budi, $pendaftaran);
        $this->kirimPendaftaran($budi, $beasiswa);

        $this->actingAs($budi)->post(route('pendaftaran.lampiran.store', $pendaftaran), [
            'judul' => 'Telat',
            'lampiran' => UploadedFile::fake()->create('telat.pdf', 50, 'application/pdf'),
        ])->assertSessionHas('error', 'Pendaftaran ini sudah dikirim, lampiran tidak dapat diubah lagi.');

        $this->actingAs($budi)->get(route('pendaftaran.lampiran.index', $pendaftaran))
            ->assertOk()
            ->assertSee('dusk="info-terkunci"', false)
            ->assertDontSee('dusk="form-lampiran"', false);
    }
}
