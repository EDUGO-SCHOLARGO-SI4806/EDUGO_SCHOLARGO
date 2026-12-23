<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadDokumenRequest;
use App\Models\DokumenPendaftaran;
use App\Models\Fr09Pendaftaran as Pendaftaran;
use App\Services\PendaftaranDokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * FR-09 / PBI #27 - Melihat dan mengganti dokumen yang sudah diunggah - Salsabila
 *
 * Halaman "Dokumen yang Dikirim" (ala halaman pengumpulan tugas di LMS) setelah
 * pendaftaran dikirim. Setiap file bisa diklik untuk membuka popup pratinjau.
 * File boleh diganti dari popup selama admin BELUM memverifikasi dokumen itu
 * (status masih "Menunggu verifikasi"). Validasi file sama dengan PBI #25.
 */
class DokumenTerkirimController extends Controller
{
    public function __construct(private PendaftaranDokumenService $pendaftaranDokumen) {}

    public function index(Pendaftaran $pendaftaran): View|RedirectResponse
    {
        Gate::authorize('kelolaDokumen', $pendaftaran);

        // Belum dikirim: unggah & ganti dokumen masih di langkah Dokumen Wajib (PBI #25).
        if ($pendaftaran->bisaUnggahDokumen()) {
            return redirect()->route('pendaftaran.dokumen.index', $pendaftaran);
        }

        $pendaftaran->load(['beasiswa.dokumenPersyaratan', 'dokumen', 'lampiranPrestasi']);
        $pendaftaran->dokumen->each->setRelation('pendaftaran', $pendaftaran);

        return view('dokumen-terkirim.index', [
            'pendaftaran' => $pendaftaran,
            'dokumenPerJenis' => $pendaftaran->dokumen->keyBy('dokumen_persyaratan_id'),
            'jumlahBisaDiganti' => $pendaftaran->dokumen->filter->bisaDiganti()->count(),
        ]);
    }

    public function update(UploadDokumenRequest $request, Pendaftaran $pendaftaran, DokumenPendaftaran $dokumen): RedirectResponse
    {
        abort_unless((int) $dokumen->pendaftaran_id === (int) $pendaftaran->id, 404);

        if ($pendaftaran->bisaUnggahDokumen()) {
            return redirect()->route('pendaftaran.dokumen.index', $pendaftaran);
        }

        $dokumen->setRelation('pendaftaran', $pendaftaran);

        if (! $dokumen->bisaDiganti()) {
            return redirect()->route('pendaftaran.dokumen-terkirim.index', $pendaftaran)
                ->with('error', $dokumen->alasanTerkunci());
        }

        $this->pendaftaranDokumen->gantiFile($dokumen, $request->file('dokumen'));

        return redirect()->route('pendaftaran.dokumen-terkirim.index', $pendaftaran)
            ->with('success', "Dokumen {$dokumen->persyaratan->nama_dokumen} berhasil diganti. Status kembali menunggu verifikasi admin.");
    }
}
