<?php

namespace Tests\Concerns;

use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Models\Scholarship;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

/**
 * FR-09 (Salsabila) - data bantu untuk test alur pendaftaran 4 langkah + ganti dokumen.
 */
trait MembuatPendaftaranFr09
{
    protected function mahasiswa(string $nama = 'Budi Santoso'): User
    {
        $user = User::factory()->create([
            'name' => $nama,
            'role' => User::ROLE_STUDENT,
        ]);

        // Formulir pendaftaran mengambil data diri dari profil mahasiswa.
        StudentProfile::create([
            'user_id' => $user->id,
            'ipk' => 3.75,
            'semester' => 5,
            ...Arr::except($this->dataFormulir(), 'motivation'),
        ]);

        return $user;
    }

    /** Beasiswa published, pendaftaran dibuka, tanpa syarat IPK/semester. */
    protected function beasiswaDibuka(string $nama = 'Beasiswa Prestasi ScholarGo 2026'): Scholarship
    {
        return Scholarship::create([
            'name' => $nama,
            'organizer' => 'Yayasan Cendekia Nusantara',
            'description' => 'Beasiswa untuk mahasiswa aktif S1.',
            'level' => 'S1',
            'category' => 'Prestasi',
            'status' => 'published',
            'start_date' => now()->subDays(7)->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
        ]);
    }

    /** @return array<string, string> */
    protected function dataFormulir(): array
    {
        return [
            'nim' => '102022400342',
            'kampus' => 'Telkom University',
            'program_studi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'phone' => '081234567890',
            'tanggal_lahir' => '2004-08-20',
            'alamat' => 'Jl. Telekomunikasi No. 1, Bandung',
            'motivation' => 'Saya ingin meringankan biaya kuliah dan fokus berprestasi.',
        ];
    }

    /** Langkah 1: isi formulir (fitur Nabil) lalu masuk ke langkah 2. */
    protected function isiFormulir(User $user, Scholarship $beasiswa): Pendaftaran
    {
        $this->actingAs($user)
            ->post(route('student.applications.review', $beasiswa), $this->dataFormulir())
            ->assertRedirect();

        return Pendaftaran::where('user_id', $user->id)->latest('id')->firstOrFail();
    }

    /** Langkah 2: unggah semua dokumen wajib. */
    protected function unggahSemuaDokumenWajib(User $user, Pendaftaran $pendaftaran): void
    {
        foreach ($pendaftaran->beasiswa->dokumenPersyaratan()->where('wajib', true)->get() as $i => $jenis) {
            $this->actingAs($user)->post(route('pendaftaran.dokumen.store', $pendaftaran), [
                'dokumen_persyaratan_id' => $jenis->id,
                'dokumen' => UploadedFile::fake()->create("dokumen-{$i}.pdf", 120, 'application/pdf'),
            ])->assertSessionHasNoErrors();
        }
    }

    /** Langkah 4: tinjau & kirim (fitur Nabil). */
    protected function kirimPendaftaran(User $user, Scholarship $beasiswa): void
    {
        $this->actingAs($user)
            ->post(route('student.applications.submit', $beasiswa), ['confirmation' => '1'])
            ->assertRedirect(route('student.scholarships.show', $beasiswa));
    }
}
