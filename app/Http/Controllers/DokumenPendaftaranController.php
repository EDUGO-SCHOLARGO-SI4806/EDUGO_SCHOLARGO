<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadDokumenRequest;
use App\Models\DokumenPendaftaran;
use App\Models\DokumenPersyaratan;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * FR-09 Upload Dokumen Persyaratan - Salsabila (102022400342)
 *
 * PBI-26  Mahasiswa mengunggah dokumen sesuai jenis yang diwajibkan   -> index(), store()
 * PBI-27  Validasi format & ukuran (PDF/JPG, maks. 2 MB)               -> UploadDokumenRequest
 * PBI-28  Mahasiswa melihat dan mengganti dokumen yang sudah diunggah -> show(), file(), update()
 */
class DokumenPendaftaranController extends Controller
{
    /** Disk privat: file tidak bisa diakses langsung lewat URL publik. */
    private const DISK = 'local';

    /** PBI-26: daftar jenis dokumen wajib + status unggahnya. */
    public function index(Pendaftaran $pendaftaran): View
    {
        Gate::authorize('kelolaDokumen', $pendaftaran);

        $pendaftaran->load(['beasiswa.dokumenPersyaratan', 'dokumen']);

        // Supaya $dokumen->bisaDiganti() di view tidak query ulang ke tabel pendaftaran.
        $pendaftaran->dokumen->each->setRelation('pendaftaran', $pendaftaran);

        return view('dokumen-pendaftaran.index', [
            'pendaftaran' => $pendaftaran,
            'dokumenPerJenis' => $pendaftaran->dokumen->keyBy('dokumen_persyaratan_id'),
        ]);
    }

    /** PBI-26 + PBI-27: unggah dokumen pertama kali untuk satu jenis dokumen. */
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
            $this->simpanFile($request->file('dokumen'), $pendaftaran),
        ));

        return redirect()
            ->route('pendaftaran.dokumen.index', $pendaftaran)
            ->with('success', "Dokumen {$persyaratan->nama_dokumen} berhasil diunggah.");
    }

    /** PBI-28: halaman detail + pratinjau dokumen. */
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

    /** PBI-28: menampilkan (inline) atau mengunduh file dokumen. */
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

    /** PBI-28 + PBI-27: mengganti file dokumen yang sudah diunggah. */
    public function update(UploadDokumenRequest $request, Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): RedirectResponse
    {
        $this->pastikanDokumenMilik($pendaftaran, $dokumen);

        if (! $dokumen->bisaDiganti()) {
            return back()->with('error', $dokumen->alasanTerkunci());
        }

        $pathLama = $dokumen->path;

        $dokumen->fill($this->simpanFile($request->file('dokumen'), $pendaftaran));
        $dokumen->versi = $dokumen->versi + 1;
        $dokumen->save();

        // File lama dihapus setelah data baru tersimpan.
        if ($pathLama && $pathLama !== $dokumen->path) {
            Storage::disk(self::DISK)->delete($pathLama);
        }

        $namaDokumen = $dokumen->persyaratan->nama_dokumen;

        return redirect()
            ->route('pendaftaran.dokumen.index', $pendaftaran)
            ->with('success', "Dokumen {$namaDokumen} berhasil diganti.");
    }

    /**
     * Simpan file ke storage privat dan kembalikan atribut untuk database.
     * Status verifikasi selalu kembali ke "menunggu" karena file-nya baru.
     *
     * @return array<string, mixed>
     */
    private function simpanFile(UploadedFile $file, Pendaftaran $pendaftaran): array
    {
        return [
            'nama_file_asli' => Str::limit($file->getClientOriginalName(), 200, ''),
            'path' => $file->store("dokumen-pendaftaran/{$pendaftaran->id}", self::DISK),
            'mime_type' => $file->getMimeType(),
            'ukuran' => $file->getSize(),
            'status_verifikasi' => DokumenPendaftaran::STATUS_MENUNGGU,
            'catatan_verifikasi' => null,
            'diunggah_pada' => now(),
        ];
    }

    /** Cegah akses dokumen milik pendaftaran lain lewat URL yang diutak-atik. */
    private function pastikanDokumenMilik(Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): void
    {
        abort_unless((int) $dokumen->pendaftaran_id === (int) $pendaftaran->id, 404);
    }
}
