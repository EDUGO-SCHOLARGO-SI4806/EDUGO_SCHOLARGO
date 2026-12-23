<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\Beasiswa;
use App\Models\Pendaftaran;
use App\Models\Fr09Pendaftaran;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\Concerns\MembuatPendaftaranFr09;
use Tests\TestCase;

/** Alur lintas-PBI: daftar -> diperiksa penyelenggara -> status, dashboard, dan laporan. */
class AlurPendaftaranSprint2Test extends TestCase
{
    use MembuatPendaftaranFr09, RefreshDatabase;

    private User $budi;
    private User $pemilik;
    private Scholarship $beasiswa;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');

        $this->budi = $this->mahasiswa();
        $this->pemilik = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $beasiswa = Beasiswa::factory()->create([
            'user_id' => $this->pemilik->id,
            'status' => 'published',
            'tanggal_buka' => now()->subDay(),
            'tanggal_tutup' => now()->addDays(10),
        ]);
        $this->beasiswa = Scholarship::findOrFail($beasiswa->id);
    }

    private function daftar(): ScholarshipApplication
    {
        $unggahan = $this->isiFormulir($this->budi, $this->beasiswa);
        $this->unggahSemuaDokumenWajib($this->budi, $unggahan);
        $this->kirimPendaftaran($this->budi, $this->beasiswa);

        return ScholarshipApplication::where('user_id', $this->budi->id)->firstOrFail();
    }

    private function tandai(ApplicationDocument $doc, bool $valid)
    {
        return $this->actingAs($this->pemilik)->patch(route('admin.documents.verify', $doc->id), [
            'is_valid' => (int) $valid, 'validation_note' => $valid ? null : 'Buram',
        ]);
    }

    public function test_dokumen_mahasiswa_sampai_ke_penyelenggara_lalu_diluluskan(): void
    {
        $app = $this->daftar();
        $this->assertSame('submitted', $app->status);
        $this->assertCount(4, $app->documents);

        $doc = $app->documents->first();
        $this->actingAs($this->pemilik)->get(route('applicants.index'))->assertOk()->assertSee('Budi Santoso');
        $this->get(route('applicants.show', $app))->assertOk()->assertSee($doc->document_name);
        foreach ([route('admin.documents.preview', $doc->id), route('applicants.documents.preview', [$app->id, $doc->id])] as $url) {
            // Berkas asli, bukan halaman pratinjau pengganti.
            $this->assertInstanceOf(BinaryFileResponse::class, $this->get($url)->assertOk()->baseResponse);
        }
        $this->get(route('applicants.documents.download', [$app->id, $doc->id]))->assertDownload($doc->original_name);

        $app->documents->each(fn ($d) => $this->tandai($d, true)->assertSessionHasNoErrors());
        $this->assertSame('verified', $app->fresh()->status);
        $pendaftaran = Pendaftaran::firstOrFail();
        $this->assertSame('dalam_seleksi', $pendaftaran->status);
        $unggahan = Fr09Pendaftaran::firstOrFail();
        $this->assertSame('diverifikasi', $unggahan->status);
        $this->assertSame('valid', $unggahan->dokumen->first()->status_verifikasi);

        $this->patch(route('admin.applications.status', $app), ['status' => 'passed'])->assertSessionHasNoErrors();
        $this->assertSame('passed', $app->fresh()->status);
        $this->assertSame(1, $this->budi->notifications()->count());

        $this->actingAs($this->budi)->get(route('pendaftaran.index'))->assertOk()->assertSee('Lolos');
        $this->get(route('pendaftaran.show', [$pendaftaran, 'tab' => 'jadwal']))->assertOk();
        $this->patch(route('pendaftaran.batal', $pendaftaran))->assertSessionHas('error');
        $this->assertSame('passed', $app->fresh()->status);

        // PBI-24: bukti tetap bisa diunduh. PBI-22: tidak bisa mendaftar ulang.
        $this->get(route('student.applications.receipt', $this->beasiswa))->assertOk();
        $this->get(route('student.scholarships.show', $this->beasiswa))->assertSee('Pendaftaran Sudah Dikirim');
        $this->get(route('student.applications.create', $this->beasiswa))->assertRedirect();
        $this->post(route('student.applications.review', $this->beasiswa), $this->dataFormulir());
        $this->post(route('student.applications.submit', $this->beasiswa), ['confirmation' => 1]);
        $this->post(route('student.applications.drafts.store', $this->beasiswa), $this->dataFormulir());
        $this->assertSame('passed', $app->fresh()->status);

        // PBI-40, 41, 42.
        $this->get(route('student.dashboard'))->assertOk()
            ->assertViewHas('regCounts', fn ($c) => $c['total'] === 1 && $c['diterima'] === 1);
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));
        $this->get(route('admin.dashboard'))->assertOk()->assertSee($this->beasiswa->name)
            ->assertViewHas('totals', fn ($t) => $t['total'] === 1 && $t['diterima'] === 1);
        $this->get(route('admin.reports.index'))->assertOk()->assertViewHas('total', 1);
        $this->assertStringContainsString('Budi Santoso', $this->get(route('admin.reports.export'))->streamedContent());
    }

    public function test_dashboard_admin_menjumlahkan_submitted_dan_verified(): void
    {
        foreach (['submitted', 'verified'] as $status) {
            ScholarshipApplication::create([
                'user_id' => $this->mahasiswa($status)->id, 'scholarship_id' => $this->beasiswa->id,
                'status' => $status, 'submitted_at' => now(),
            ]);
        }

        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))->get(route('admin.dashboard'))
            ->assertViewHas('totals', fn ($t) => $t['total'] === 2 && $t['diproses'] === 2);
    }

    public function test_penyelenggara_lain_tidak_bisa_memeriksa_atau_mengubah_status(): void
    {
        $app = $this->daftar();
        $doc = $app->documents->first();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_ORGANIZER]));
        $this->patch(route('admin.documents.verify', $doc->id), ['is_valid' => 1])->assertForbidden();
        $this->get(route('admin.documents.preview', $doc->id))->assertForbidden();
        $this->patch(route('admin.applications.status', $app), ['status' => 'failed', 'status_note' => 'x'])->assertForbidden();

        $this->assertNull($doc->fresh()->is_valid);
        $this->assertSame('submitted', $app->fresh()->status);
    }

    public function test_file_yang_diganti_ikut_berubah_di_penyelenggara(): void
    {
        $app = $this->daftar();
        $unggahan = Fr09Pendaftaran::firstOrFail();
        $dokumen = $unggahan->dokumen->first();

        $this->actingAs($this->budi)->put(route('pendaftaran.dokumen-terkirim.update', [$unggahan, $dokumen]), [
            'dokumen' => UploadedFile::fake()->create('baru.pdf', 80, 'application/pdf'),
        ])->assertSessionHas('success');

        $doc = $app->documents()->where('original_name', 'baru.pdf')->firstOrFail();
        $this->assertNotNull($doc->diskBerkas());
        $this->assertSame(4, $app->documents()->count());

        $this->tandai($doc, false);
        $this->assertSame('tidak_valid', $dokumen->fresh()->status_verifikasi);
        $this->assertSame(1, $this->budi->notifications()->count());
    }

    public function test_dokumen_tidak_valid_langsung_menolak_pendaftaran(): void
    {
        $app = $this->daftar();
        [$pertama, $kedua] = $app->documents;

        $this->tandai($pertama, true);
        $this->assertSame('submitted', $app->fresh()->status);

        $this->tandai($kedua, false)->assertSessionHasNoErrors();
        $this->assertSame('failed', $app->fresh()->status);
        $this->assertStringContainsString('Buram', $app->fresh()->status_note);
        $this->assertSame('tidak_lolos', Pendaftaran::firstOrFail()->status);
        $this->assertSame('tidak_lolos', Fr09Pendaftaran::firstOrFail()->status);
        $this->assertSame(1, $this->budi->notifications()->count());

        $this->get(route('applicants.show', $app))->assertOk()->assertSee('Tidak Lolos');
        $this->actingAs($this->budi)->get(route('student.applications.show', $app))->assertOk()->assertSee('Tidak Lolos');
    }

    public function test_batal_menarik_pendaftaran_dan_bisa_daftar_ulang(): void
    {
        $app = $this->daftar();
        $pendaftaran = Pendaftaran::firstOrFail();

        $this->actingAs($this->budi)
            ->patch(route('pendaftaran.batal', $pendaftaran), ['alasan_pembatalan' => 'Berubah pikiran'])
            ->assertSessionHas('success');
        $this->get(route('pendaftaran.show', $pendaftaran))->assertSee('Dibatalkan')->assertSee('Berubah pikiran');
        $this->assertSame('draft', $app->fresh()->status);
        $this->actingAs($this->pemilik)->get(route('applicants.index'))->assertDontSee('Budi Santoso');

        $this->isiFormulir($this->budi, $this->beasiswa);
        $this->kirimPendaftaran($this->budi, $this->beasiswa);
        $this->assertSame('submitted', $app->fresh()->status);
        $this->assertSame('menunggu_verifikasi', $pendaftaran->fresh()->status);
        $this->assertNull($pendaftaran->fresh()->dibatalkan_pada);
        $this->assertSame(4, $app->documents()->count());
    }

    public function test_profil_menampilkan_data_yang_belum_lengkap(): void
    {
        $this->budi->studentProfile->update(['alamat' => null]);

        $this->actingAs($this->budi)->get(route('profile.show'))->assertOk()
            ->assertSee('Belum dilengkapi: Alamat, Kartu Tanda Mahasiswa (KTM), Transkrip Nilai, Foto Profil');
    }

    public function test_semua_halaman_mahasiswa_memakai_satu_navbar_yang_sama(): void
    {
        $this->actingAs($this->budi);
        $this->cekNavbar(route('student.applications.create', $this->beasiswa));

        $unggahan = $this->isiFormulir($this->budi, $this->beasiswa);
        $this->cekNavbar(route('pendaftaran.dokumen.index', $unggahan));
        $this->unggahSemuaDokumenWajib($this->budi, $unggahan);
        $this->cekNavbar(route('pendaftaran.lampiran.index', $unggahan));
        $this->cekNavbar(route('student.applications.confirm', $this->beasiswa));
        $this->kirimPendaftaran($this->budi, $this->beasiswa);

        $app = ScholarshipApplication::where('user_id', $this->budi->id)->firstOrFail();
        foreach ([
            route('beasiswa.index'), route('student.scholarships.show', $this->beasiswa),
            route('student.applications.index'), route('student.applications.show', $app),
            route('pendaftaran.index'), route('pendaftaran.show', Pendaftaran::firstOrFail()),
            route('pendaftaran.dokumen.list'), route('pendaftaran.dokumen-terkirim.index', $unggahan),
            route('student.bookmarks.index'), route('student.applications.drafts.index'),
            route('student.dashboard'), route('notifications.index'),
            route('profile.show'), route('profile.edit'), route('profile.documents'),
        ] as $url) {
            $this->cekNavbar($url);
        }
    }

    public function test_jadwal_seleksi_dibuka_dari_detail_pendaftaranku(): void
    {
        $app = $this->daftar();
        $pendaftaran = Pendaftaran::firstOrFail();
        $jadwal = route('pendaftaran.show', [$pendaftaran, 'tab' => 'jadwal']);

        $this->actingAs($this->budi);
        $this->get(route('student.applications.show', $app))->assertSee($jadwal, false);
        $this->get($jadwal)->assertOk()->assertSee(route('student.applications.show', $app), false);

        // Setelah dibatalkan tetap tampil di Pendaftaranku dengan status Dibatalkan, tanpa tombol Batalkan.
        $this->patch(route('pendaftaran.batal', $pendaftaran))->assertSessionHas('success');
        $detail = route('pendaftaran.show', $pendaftaran);
        $this->get(route('student.applications.index'))->assertSeeInOrder([$pendaftaran->beasiswa->nama, 'Dibatalkan', $detail])
            ->assertDontSee('data-action=', false)->assertSee('Menampilkan 1 pendaftaran');
        $this->get(route('student.applications.index', ['q' => 'tidak-ada-yang-cocok']))->assertDontSee($detail);
        $this->get($jadwal)->assertOk()->assertSee('Kembali ke Pendaftaranku')->assertSee(route('student.applications.index'), false);

        // Mendaftar ulang: hanya tampil sekali, sebagai pendaftaran aktif.
        $app->fresh()->update(['status' => 'submitted', 'submitted_at' => now()]);
        $this->get(route('student.applications.index'))->assertSee('Menampilkan 1 pendaftaran')->assertDontSee($detail.'"', false);
    }

    public function test_batalkan_langsung_dari_kartu_pendaftaranku(): void
    {
        $app = $this->daftar();
        $pendaftaran = Pendaftaran::firstOrFail();
        $daftar = route('student.applications.index');
        $tombol = 'data-action="'.route('pendaftaran.batal', $pendaftaran).'"';

        $this->actingAs($this->budi)->get($daftar)->assertSee($tombol, false);

        // Sudah diverifikasi: tombolnya hilang.
        $app->update(['status' => 'verified']);
        $this->get($daftar)->assertDontSee($tombol, false);

        $app->update(['status' => 'submitted']);
        $this->from($daftar)->followingRedirects()
            ->patch(route('pendaftaran.batal', $pendaftaran))
            ->assertSee('id="popup-dihapus"', false)
            ->assertSee('<strong>Pendaftaran '.e($pendaftaran->beasiswa->nama).'</strong> berhasil dibatalkan', false)
            ->assertDontSee($tombol, false);
        // Hanya muncul sekali.
        $this->get($daftar)->assertDontSee('id="popup-dihapus"', false);
        $this->assertSame('dibatalkan', $pendaftaran->fresh()->status);
    }

    public function test_simpan_draf_dari_langkah_dokumen_tidak_menghapus_isian(): void
    {
        $this->isiFormulir($this->budi, $this->beasiswa);
        $unggahan = \App\Models\Fr09Pendaftaran::where('user_id', $this->budi->id)->firstOrFail();
        $simpan = route('student.applications.drafts.store', $this->beasiswa);
        $isian = fn () => ScholarshipApplication::where('user_id', $this->budi->id)->first()?->applicant_data['motivation'];

        $this->actingAs($this->budi);
        $this->get(route('pendaftaran.dokumen.index', $unggahan))->assertSee('action="'.$simpan.'"', false);
        // Langkah 3 baru terbuka setelah dokumen wajib lengkap.
        $unggahan->beasiswa->dokumenPersyaratan()->update(['wajib' => false]);
        $this->get(route('pendaftaran.lampiran.index', $unggahan))->assertSee('action="'.$simpan.'"', false);

        // Isian masih di sesi, lalu (simpan kedua) hanya ada di draf.
        $this->post($simpan)->assertRedirect(route('student.applications.drafts.index'));
        $awal = $isian();
        $this->assertNotEmpty($awal);
        $this->post($simpan)->assertRedirect(route('student.applications.drafts.index'));
        $this->assertSame($awal, $isian());

        // Dari formulir, alasan yang sengaja dikosongkan tetap ikut tersimpan kosong.
        $this->post($simpan, ['motivation' => '']);
        $this->assertNull($isian());
    }

    public function test_hapus_tersimpan_menampilkan_popup(): void
    {
        $beasiswa = \App\Models\Beasiswa::findOrFail($this->beasiswa->id);
        $this->budi->favoriteBeasiswas()->attach($beasiswa->id);

        $this->actingAs($this->budi)->from(route('student.bookmarks.index'))->followingRedirects()
            ->delete(route('student.bookmarks.destroy', $beasiswa))
            ->assertOk()
            ->assertSee('<strong>'.e($beasiswa->nama).'</strong> berhasil dihapus', false);
        $this->assertSame(0, $this->budi->favoriteBeasiswas()->count());
    }

    private function cekNavbar(string $url): void
    {
        $html = $this->get($url)->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, '<header'), $url);
        $this->assertSame(1, substr_count($html, 'class="sg-student-header"'), $url);
        $this->assertSame(7, substr_count($html, 'class="pill-link"'), $url);
        $this->assertStringNotContainsString('>Jadwal Seleksi</a>', $html, $url);
    }
}
