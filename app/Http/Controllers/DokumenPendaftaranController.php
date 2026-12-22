<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadDokumenRequest;
use App\Models\DokumenPendaftaran;
use App\Models\DokumenPersyaratan;
use App\Models\Pendaftaran;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\User;
use App\Services\PendaftaranDokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * FR-09 Upload Dokumen Persyaratan - Salsabila (102022400342)
 *
 * PBI #25  Unggah dokumen sesuai jenis wajib + validasi PDF/JPG maks. 2 MB
 *          (langkah 2 pendaftaran, sebelum dikirim)  -> index(), store(), update()
 *          Validasi file ada di UploadDokumenRequest.
 * PBI #27  Melihat dokumen yang sudah diunggah      -> show(), file()
 *          Mengganti setelah dikirim ada di DokumenTerkirimController.
 */
class DokumenPendaftaranController extends Controller
{
    private const DISK = PendaftaranDokumenService::DISK;

    public function __construct(private PendaftaranDokumenService $pendaftaranDokumen) {}

    /**
     * PBI #27: tombol "Lihat Dokumen Pendaftaran" di detail beasiswa (setelah dikirim)
     * membuka halaman Dokumen yang Dikirim.
     */
    public function dariBeasiswa(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user?->role === User::ROLE_STUDENT, 403);

        $sudahDikirim = ScholarshipApplication::where('user_id', $user->id)
            ->where('scholarship_id', $scholarship->id)
            ->where('status', ScholarshipApplication::STATUS_SUBMITTED)
            ->exists();

        if (! $sudahDikirim) {
            return redirect()->route('student.scholarships.show', $scholarship)
                ->with('application_error', 'Kirim formulir pendaftaran terlebih dahulu.');
        }

        $pendaftaran = $this->pendaftaranDokumen->siapkan($user, $scholarship);

        return redirect()->route('pendaftaran.dokumen-terkirim.index', $pendaftaran);
    }

    /** PBI #25: daftar jenis dokumen wajib + status unggahnya (langkah 2). */
    public function index(Pendaftaran $pendaftaran): View|RedirectResponse
    {
        Gate::authorize('kelolaDokumen', $pendaftaran);

        // Sudah dikirim: lihat & ganti dokumen ada di halaman PBI #27.
        if (! $pendaftaran->bisaUnggahDokumen()) {
            return redirect()->route('pendaftaran.dokumen-terkirim.index', $pendaftaran);
        }

        $pendaftaran->load(['beasiswa.dokumenPersyaratan', 'dokumen']);

        // Supaya $dokumen->bisaDiganti() di view tidak query ulang ke tabel pendaftaran.
        $pendaftaran->dokumen->each->setRelation('pendaftaran', $pendaftaran);

        return view('dokumen-pendaftaran.index', [
            'pendaftaran' => $pendaftaran,
            'dokumenPerJenis' => $pendaftaran->dokumen->keyBy('dokumen_persyaratan_id'),
            // Terisi kalau mahasiswa sedang mengisi pendaftaran (belum dikirim).
            'beasiswaDidaftar' => $this->pendaftaranDokumen->beasiswaYangSedangDidaftar($pendaftaran),
        ]);
    }

    /** PBI #25: unggah dokumen pertama kali untuk satu jenis dokumen. */
    public function store(UploadDokumenRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        if (! $pendaftaran->bisaUnggahDokumen()) {
            return back()->with('error', 'Pendaftaran ini sudah dikirim, dokumen tidak dapat diubah lagi.');
        }

        $persyaratan = DokumenPersyaratan::findOrFail((int) $request->validated('dokumen_persyaratan_id'));

        $sudahAda = $pendaftaran->dokumen()
            ->where('dokumen_persyaratan_id', $persyaratan->id)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', "Dokumen {$persyaratan->nama_dokumen} sudah diunggah. Gunakan tombol Ganti File untuk menggantinya.");
        }

        $pendaftaran->dokumen()->create(array_merge(
            ['dokumen_persyaratan_id' => $persyaratan->id],
            $this->pendaftaranDokumen->atributFile($request->file('dokumen'), $pendaftaran),
        ));

        return redirect()
            ->route('pendaftaran.dokumen.index', $pendaftaran)
            ->with('success', "Dokumen {$persyaratan->nama_dokumen} berhasil diunggah.");
    }

    /** PBI #27: halaman detail + pratinjau dokumen. */
    public function show(Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): View
    {
        Gate::authorize('view', $pendaftaran);
        $this->pastikanDokumenMilik($pendaftaran, $dokumen);

        $pendaftaran->load(['beasiswa', 'user']);
        $dokumen->load('persyaratan');

        return view('dokumen-pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'dokumen' => $dokumen,
        ]);
    }

    /** PBI #27: menampilkan (inline) atau mengunduh file dokumen. */
    public function file(Request $request, Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): StreamedResponse
    {
        Gate::authorize('view', $pendaftaran);
        $this->pastikanDokumenMilik($pendaftaran, $dokumen);

        $disk = Storage::disk(self::DISK);
        abort_unless($disk->exists($dokumen->path), 404, 'File dokumen tidak ditemukan.');

        if ($request->boolean('unduh')) {
            return $disk->download($dokumen->path, $dokumen->nama_file_asli);
        }

        return $disk->response($dokumen->path, $dokumen->nama_file_asli, [
            'Content-Type' => $dokumen->mime_type,
        ]);
    }

    /** PBI #25: mengganti file dokumen sebelum pendaftaran dikirim. */
    public function update(UploadDokumenRequest $request, Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): RedirectResponse
    {
        $this->pastikanDokumenMilik($pendaftaran, $dokumen);

        if (! $pendaftaran->bisaUnggahDokumen()) {
            return redirect()->route('pendaftaran.dokumen-terkirim.index', $pendaftaran)
                ->with('error', 'Pendaftaran sudah dikirim. Ganti dokumen lewat halaman ini selama admin belum memverifikasi.');
        }

        $this->pendaftaranDokumen->gantiFile($dokumen, $request->file('dokumen'));

        return redirect()
            ->route('pendaftaran.dokumen.index', $pendaftaran)
            ->with('success', "Dokumen {$dokumen->persyaratan->nama_dokumen} berhasil diganti.");
    }

    /** Cegah akses dokumen milik pendaftaran lain lewat URL yang diutak-atik. */
    private function pastikanDokumenMilik(Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): void
    {
        abort_unless((int) $dokumen->pendaftaran_id === (int) $pendaftaran->id, 404);
    }
}
