<?php

namespace Tests\Browser\Support;

use App\Models\DokumenPendaftaran;
use App\Models\Fr09Beasiswa;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\PendaftaranDokumenService;
use Illuminate\Support\Facades\Storage;
use Laravel\Dusk\Browser;

/**
 * FR-09 (Salsabila) - data & langkah bantu untuk test Dusk PBI #25, #26, #27.
 * Alur: 1 Isi formulir -> 2 Dokumen wajib (#25) -> 3 Lampiran prestasi (#26) -> 4 Tinjau & kirim
 * Setelah dikirim: Dokumen yang Dikirim (#27), ala LMS + popup pratinjau.
 *
 * Test memakai database yang sama dengan `php artisan serve` (database.sqlite).
 * Data test dibuat dengan nama/email khusus lalu DIHAPUS lagi di tearDown(),
 * jadi data seeder (akun budi, dll.) tidak ikut terhapus.
 */
trait PendaftaranFr09
{
    /** @var list<string> file sementara yang dihapus setelah test */
    protected array $fileSementara = [];

    protected ?User $userUji = null;

    protected ?Scholarship $beasiswaUji = null;

    protected function tearDown(): void
    {
        $this->hapusDataUji();

        foreach ($this->fileSementara as $path) {
            @unlink($path);
        }

        parent::tearDown();
    }

    private function hapusDataUji(): void
    {
        if ($this->beasiswaUji) {
            $salinan = Fr09Beasiswa::where('scholarship_id', $this->beasiswaUji->id)->first();

            if ($salinan) {
                foreach (Pendaftaran::where('beasiswa_id', $salinan->id)->get() as $pendaftaran) {
                    $pendaftaran->lampiranPrestasi()->delete();
                    $pendaftaran->dokumen()->delete();
                    Storage::disk('local')->deleteDirectory("dokumen-pendaftaran/{$pendaftaran->id}");
                    Storage::disk('local')->deleteDirectory("lampiran-prestasi/{$pendaftaran->id}");
                    $pendaftaran->delete();
                }

                $salinan->dokumenPersyaratan()->delete();
                $salinan->delete();
            }

            ScholarshipApplication::where('scholarship_id', $this->beasiswaUji->id)->delete();
            $this->beasiswaUji->delete();
        }

        if ($this->userUji) {
            StudentProfile::where('user_id', $this->userUji->id)->delete();
            $this->userUji->delete();
        }
    }

    /** Mahasiswa dengan profil lengkap, jadi formulir Nabil sudah terisi otomatis. */
    protected function mahasiswaDenganProfil(): User
    {
        $user = $this->userUji = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'dusk.fr09.'.uniqid().'@mahasiswa.test',
            'role' => User::ROLE_STUDENT,
        ]);

        StudentProfile::create([
            'user_id' => $user->id,
            'ipk' => 3.65,
            'semester' => 5,
            'nim' => '102022400342',
            'kampus' => 'Telkom University',
            'program_studi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'phone' => '081234567890',
            'tanggal_lahir' => '2004-08-20',
            'alamat' => 'Jl. Telekomunikasi No. 1, Bandung',
        ]);

        return $user;
    }

    protected function beasiswaDibuka(): Scholarship
    {
        return $this->beasiswaUji = Scholarship::create([
            'name' => 'Beasiswa Prestasi ScholarGo 2026',
            'organizer' => 'Yayasan Cendekia Nusantara',
            'description' => 'Beasiswa untuk mahasiswa aktif S1.',
            'level' => 'S1',
            'category' => 'Prestasi',
            'status' => 'published',
            'start_date' => now()->subDays(7)->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
        ]);
    }

    /** Langkah 1 lewat browser: isi alasan mendaftar lalu lanjut ke dokumen wajib. */
    protected function isiFormulirDiBrowser(Browser $browser, User $user, Scholarship $beasiswa): Pendaftaran
    {
        $browser->loginAs($user)
            ->visit(route('student.applications.create', $beasiswa))
            ->type('motivation', 'Saya ingin meringankan biaya kuliah dan fokus berprestasi.')
            ->click('@lanjut-dokumen')
            ->waitFor('@langkah-pendaftaran')
            ->assertSee('Upload Dokumen Persyaratan');

        return Pendaftaran::where('user_id', $user->id)->latest('id')->firstOrFail();
    }

    /**
     * Pendaftaran yang sudah dikirim (langkah 1-4 selesai) dengan 4 dokumen wajib
     * berstatus "Menunggu verifikasi". Dipakai test PBI #27.
     */
    protected function pendaftaranTerkirim(User $user, Scholarship $beasiswa): Pendaftaran
    {
        $layanan = app(PendaftaranDokumenService::class);
        $pendaftaran = $layanan->siapkan($user, $beasiswa);
        $this->lengkapiDokumenWajib($pendaftaran);

        ScholarshipApplication::create([
            'user_id' => $user->id,
            'scholarship_id' => $beasiswa->id,
            'applicant_data' => ['name' => $user->name, 'email' => $user->email, 'nim' => '102022400342'],
            'status' => ScholarshipApplication::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);
        $layanan->tandaiTerkirim($pendaftaran);

        return $pendaftaran->fresh();
    }

    /** Langkah 2 tanpa browser (untuk mempercepat test PBI #26 dan #27). */
    protected function lengkapiDokumenWajib(Pendaftaran $pendaftaran): void
    {
        foreach ($pendaftaran->beasiswa->dokumenPersyaratan()->where('wajib', true)->get() as $i => $jenis) {
            $path = "dokumen-pendaftaran/{$pendaftaran->id}/dusk-{$jenis->id}.pdf";
            Storage::disk('local')->put($path, "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");

            DokumenPendaftaran::create([
                'pendaftaran_id' => $pendaftaran->id,
                'dokumen_persyaratan_id' => $jenis->id,
                'nama_file_asli' => 'dokumen-'.($i + 1).'.pdf',
                'path' => $path,
                'mime_type' => 'application/pdf',
                'ukuran' => 60,
                'versi' => 1,
                'status_verifikasi' => DokumenPendaftaran::STATUS_MENUNGGU,
                'diunggah_pada' => now(),
            ]);
        }
    }

    protected function filePdf(string $nama): string
    {
        return $this->fileSementara(
            $nama,
            "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF"
        );
    }

    protected function fileJpg(string $nama): string
    {
        return $this->fileSementara($nama, base64_decode(
            '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA='
        ));
    }

    protected function filePng(string $nama): string
    {
        return $this->fileSementara($nama, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    private function fileSementara(string $nama, string $isi): string
    {
        $folder = sys_get_temp_dir().DIRECTORY_SEPARATOR.'fr09-dusk';
        if (! is_dir($folder)) {
            mkdir($folder);
        }

        $path = $folder.DIRECTORY_SEPARATOR.$nama;
        file_put_contents($path, $isi);
        $this->fileSementara[] = $path;

        return $path;
    }
}
