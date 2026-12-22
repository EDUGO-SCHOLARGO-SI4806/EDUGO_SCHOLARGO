<?php

namespace App\Http\Controllers\Admin;

use App\Actions\UpdateApplicationStatusAction;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\HasilTahapan;
use App\Models\Pendaftaran;
use App\Models\ScholarshipApplication;
use App\Models\TahapanSeleksi;
use App\Services\SinkronPendaftaran;
use Illuminate\Http\Request;

// PBI 35 (sisi penyelenggara): mengisi jadwal tahapan seleksi dan hasil tiap tahapan
// yang tampil di tab "Jadwal & Progres Seleksi" milik mahasiswa.
class JadwalSeleksiController extends Controller
{
    // Daftar tahapan + form tambah/ubah (?edit=id mengisi form dengan tahapan itu)
    public function index(Request $request, Beasiswa $beasiswa)
    {
        $this->cekPemilik($beasiswa);

        $tahapan = $beasiswa->tahapanSeleksi;
        $edit = $tahapan->firstWhere('id', (int) $request->query('edit'));

        return view('admin.jadwal-seleksi.index', compact('beasiswa', 'tahapan', 'edit'));
    }

    public function store(Request $request, Beasiswa $beasiswa)
    {
        $this->cekPemilik($beasiswa);

        $beasiswa->tahapanSeleksi()->create($this->validasiTahapan($request, $beasiswa));

        return redirect()->route('admin.jadwal-seleksi.index', $beasiswa)
            ->with('success', 'Tahapan seleksi berhasil ditambahkan.');
    }

    public function update(Request $request, Beasiswa $beasiswa, TahapanSeleksi $tahapan)
    {
        $this->cekPemilik($beasiswa, $tahapan);

        $tahapan->update($this->validasiTahapan($request, $beasiswa, $tahapan));

        return redirect()->route('admin.jadwal-seleksi.index', $beasiswa)
            ->with('success', 'Tahapan seleksi berhasil diperbarui.');
    }

    public function destroy(Beasiswa $beasiswa, TahapanSeleksi $tahapan)
    {
        $this->cekPemilik($beasiswa, $tahapan);

        $tahapan->delete(); // hasil tahapan ikut terhapus (cascade)

        return redirect()->route('admin.jadwal-seleksi.index', $beasiswa)
            ->with('success', 'Tahapan seleksi berhasil dihapus.');
    }

    // Hasil tiap tahapan untuk satu pendaftar (Langkah 2 di halaman Detail Pendaftar).
    // Hanya bisa diisi saat pendaftaran Diverifikasi (mahasiswa melihatnya sebagai "Dalam Seleksi").
    // Kalau ada tahapan Tidak Lolos, status pendaftaran langsung menjadi Tidak Lolos (final).
    public function simpanHasil(Request $request, ScholarshipApplication $application, UpdateApplicationStatusAction $ubahStatus)
    {
        abort_if((int) $application->scholarship?->user_id !== (int) auth()->id(), 403);

        if ($application->status !== ScholarshipApplication::STATUS_VERIFIED) {
            return back()->withErrors(['hasil' => 'Hasil tahapan hanya bisa diisi saat status pendaftaran Diverifikasi.']);
        }

        $data = $request->validate([
            'hasil'           => 'array',
            'hasil.*.status'  => 'required|in:' . implode(',', array_keys(HasilTahapan::STATUS)),
            'hasil.*.catatan' => 'nullable|string|max:500',
        ]);

        // Hasil tahapan yang dilihat mahasiswa menempel di tabel pendaftarans (lihat SinkronPendaftaran)
        $pendaftaran = $this->pendaftaranDari($application);
        if (! $pendaftaran) {
            app(SinkronPendaftaran::class)->statusBerubah($application);
            $pendaftaran = $this->pendaftaranDari($application);
        }
        abort_if(! $pendaftaran, 404);

        $tahapan = TahapanSeleksi::where('beasiswa_id', $application->scholarship_id)->orderBy('urutan')->get();
        $tahapGagal = null;

        foreach ($tahapan as $t) {
            $isi = $data['hasil'][$t->id] ?? null;
            if (! $isi) {
                continue;
            }

            HasilTahapan::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id, 'tahapan_seleksi_id' => $t->id],
                ['status' => $isi['status'], 'catatan' => $isi['catatan'] ?? null]
            );

            if ($isi['status'] === 'tidak_lolos' && ! $tahapGagal) {
                $tahapGagal = ['nama' => $t->nama, 'catatan' => $isi['catatan'] ?? null];
            }
        }

        if ($tahapGagal) {
            // Pakai jalur ubah status yang sama dengan Langkah 3, supaya notifikasi ke mahasiswa ikut terkirim
            $catatan = $tahapGagal['catatan'] ?: 'Tidak lolos pada tahap ' . $tahapGagal['nama'] . '.';
            $ubahStatus->execute($application, ApplicationStatus::Failed, $catatan);

            return back()->with('success', 'Hasil tahapan disimpan. Pendaftar tidak lolos pada tahap ' . $tahapGagal['nama'] . ', jadi status pendaftaran menjadi Tidak Lolos.');
        }

        return back()->with('success', 'Hasil tahapan seleksi berhasil disimpan.');
    }

    public static function pendaftaranDari(ScholarshipApplication $application): ?Pendaftaran
    {
        return Pendaftaran::where('user_id', $application->user_id)
            ->where('beasiswa_id', $application->scholarship_id)
            ->first();
    }

    // Penyelenggara hanya boleh mengatur beasiswa miliknya sendiri
    private function cekPemilik(Beasiswa $beasiswa, ?TahapanSeleksi $tahapan = null): void
    {
        abort_if((int) $beasiswa->user_id !== (int) auth()->id(), 403, 'Anda tidak berhak mengatur jadwal beasiswa milik penyelenggara lain.');
        abort_if($tahapan && $tahapan->beasiswa_id !== $beasiswa->id, 404);
    }

    private function validasiTahapan(Request $request, Beasiswa $beasiswa, ?TahapanSeleksi $tahapan = null): array
    {
        return $request->validate([
            'urutan'          => 'required|integer|min:1|max:50|unique:tahapan_seleksis,urutan,' . ($tahapan?->id ?? 'NULL') . ',id,beasiswa_id,' . $beasiswa->id,
            'nama'            => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_mulai'     => 'nullable|date_format:H:i',
            'waktu_selesai'   => 'nullable|date_format:H:i|after:waktu_mulai',
            'keterangan'      => 'nullable|string|max:255',
            'deskripsi'       => 'nullable|string|max:1000',
        ], [
            'urutan.unique'                  => 'Urutan ini sudah dipakai tahapan lain.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'waktu_selesai.after'            => 'Jam selesai harus setelah jam mulai.',
        ]);
    }
}
