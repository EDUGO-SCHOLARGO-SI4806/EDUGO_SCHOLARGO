<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadLampiranRequest;
use App\Models\LampiranPrestasi;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Services\PendaftaranDokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * FR-09 / PBI #26 - Upload Lampiran Prestasi (opsional) - Salsabila
 *
 * Langkah 3 pendaftaran. Mahasiswa boleh menambahkan sertifikat lomba,
 * organisasi, atau penghargaan beserta keterangannya, atau melewati langkah ini.
 */
class LampiranPrestasiController extends Controller
{
    private const DISK = PendaftaranDokumenService::DISK;

    public function __construct(private PendaftaranDokumenService $pendaftaranDokumen) {}

    public function index(Pendaftaran $pendaftaran): View|RedirectResponse
    {
        Gate::authorize('kelolaDokumen', $pendaftaran);

        // Langkah 3 baru terbuka setelah dokumen wajib (langkah 2) lengkap.
        if ($pendaftaran->bisaUnggahDokumen() && ! $this->pendaftaranDokumen->dokumenLengkap($pendaftaran)) {
            return redirect()->route('pendaftaran.dokumen.index', $pendaftaran)
                ->with('error', 'Unggah semua dokumen wajib terlebih dahulu sebelum menambahkan lampiran prestasi.');
        }

        $pendaftaran->load(['beasiswa', 'lampiranPrestasi']);

        return view('lampiran-prestasi.index', [
            'pendaftaran' => $pendaftaran,
            'lampiran' => $pendaftaran->lampiranPrestasi,
            'maksLampiran' => LampiranPrestasi::MAKS_PER_PENDAFTARAN,
            'beasiswaDidaftar' => $this->pendaftaranDokumen->beasiswaYangSedangDidaftar($pendaftaran),
        ]);
    }

    public function store(UploadLampiranRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        if (! $pendaftaran->bisaUnggahDokumen()) {
            return back()->with('error', 'Pendaftaran ini sudah dikirim, lampiran tidak dapat diubah lagi.');
        }

        if ($pendaftaran->lampiranPrestasi()->count() >= LampiranPrestasi::MAKS_PER_PENDAFTARAN) {
            return back()->withInput()->with('error', 'Maksimal '.LampiranPrestasi::MAKS_PER_PENDAFTARAN.' lampiran prestasi. Hapus salah satu lampiran untuk menambah yang baru.');
        }

        $file = $request->file('lampiran');

        $pendaftaran->lampiranPrestasi()->create([
            'judul' => $request->validated('judul'),
            'keterangan' => $request->validated('keterangan'),
            'nama_file_asli' => Str::limit($file->getClientOriginalName(), 200, ''),
            'path' => $file->store("lampiran-prestasi/{$pendaftaran->id}", self::DISK),
            'mime_type' => $file->getMimeType(),
            'ukuran' => $file->getSize(),
        ]);

        return redirect()->route('pendaftaran.lampiran.index', $pendaftaran)
            ->with('success', 'Lampiran "'.$request->validated('judul').'" berhasil ditambahkan.');
    }

    public function destroy(Pendaftaran $pendaftaran, LampiranPrestasi $lampiran): RedirectResponse
    {
        Gate::authorize('kelolaDokumen', $pendaftaran);
        $this->pastikanMilik($pendaftaran, $lampiran);

        if (! $pendaftaran->bisaUnggahDokumen()) {
            return back()->with('error', 'Pendaftaran ini sudah dikirim, lampiran tidak dapat dihapus.');
        }

        Storage::disk(self::DISK)->delete($lampiran->path);
        $lampiran->delete();

        return redirect()->route('pendaftaran.lampiran.index', $pendaftaran)
            ->with('success', 'Lampiran "'.$lampiran->judul.'" berhasil dihapus.');
    }

    public function file(Request $request, Pendaftaran $pendaftaran, LampiranPrestasi $lampiran): StreamedResponse
    {
        Gate::authorize('view', $pendaftaran);
        $this->pastikanMilik($pendaftaran, $lampiran);

        $disk = Storage::disk(self::DISK);
        abort_unless($disk->exists($lampiran->path), 404, 'File lampiran tidak ditemukan.');

        if ($request->boolean('unduh')) {
            return $disk->download($lampiran->path, $lampiran->nama_file_asli);
        }

        return $disk->response($lampiran->path, $lampiran->nama_file_asli, [
            'Content-Type' => $lampiran->mime_type,
        ]);
    }

    private function pastikanMilik(Pendaftaran $pendaftaran, LampiranPrestasi $lampiran): void
    {
        abort_unless((int) $lampiran->pendaftaran_id === (int) $pendaftaran->id, 404);
    }
}
