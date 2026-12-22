<?php

namespace App\Http\Controllers;

use App\Models\RegistrationPeriod;
use App\Models\RequiredDocument;
use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use Illuminate\Http\Request;

class ScholarshipRequirementController extends Controller
{
    /**
     * Menampilkan daftar beasiswa dan ringkasan persyaratan terpadu (PBI-13)
     * (Kriteria Akademik, Dokumen Persyaratan, dan Periode Pendaftaran)
     */
    public function index()
    {
        $this->syncAllBeasiswas();

        $scholarships = Scholarship::ownedBy(auth()->id())
            ->with(['requirement', 'requiredDocuments', 'registrationPeriod'])
            ->get();

        return view('requirements.index', compact('scholarships'));
    }

    /**
     * Menampilkan form terpadu kelola persyaratan beasiswa (PBI-13)
     * Menggabungkan Kriteria IPK & Semester, Dokumen Wajib, dan Periode Pendaftaran
     */
    public function edit($id)
    {
        $scholarship = $this->getScholarship($id);
        $scholarship->load(['requirement', 'requiredDocuments', 'registrationPeriod']);
        
        $requirement = $scholarship->requirement ?? new ScholarshipRequirement([
            'scholarship_id' => $scholarship->id,
            'min_gpa' => 3.00,
            'min_semester' => 1,
        ]);

        $period = $scholarship->registrationPeriod ?? new RegistrationPeriod([
            'scholarship_id' => $scholarship->id,
            'open_date'      => now()->toDateString(),
            'close_date'     => now()->addDays(30)->toDateString(),
            'is_active'      => true,
            'description'    => "Periode pendaftaran {$scholarship->name}",
        ]);

        $presetDocuments = [
            'Transkrip Nilai Akademik' => 'Transkrip nilai akademik semester terakhir yang disahkan oleh pihak fakultas/kampus.',
            'Kartu Tanda Penduduk (KTP)' => 'Salinan identitas resmi KTP elektronik yang masih berlaku dan terbaca jelas.',
            'Kartu Tanda Mahasiswa (KTM)' => 'Kartu identitas mahasiswa aktif dari perguruan tinggi asal.',
            'Surat Rekomendasi Dosen / Kampus' => 'Surat rekomendasi resmi dari dosen pembimbing akademik atau pimpinan fakultas.',
            'Surat Pernyataan Tidak Menerima Beasiswa Lain' => 'Surat pernyataan bermeterai bahwa pendaftar tidak sedang menerima beasiswa dari instansi lain.',
            'Surat Keterangan Tidak Mampu (SKTM) / Slip Gaji Orang Tua' => 'Dokumen keterangan kondisi finansial keluarga dari kelurahan atau instansi terkait.',
            'Motivation Letter / Esai Beasiswa' => 'Esai motivasi diri dan rencana kontribusi studi (maksimal 2 halaman).',
            'Sertifikat Prestasi / Organisasi' => 'Piagam penghargaan akademik/non-akademik atau bukti keaktifan organisasi mahasiswa.',
        ];

        return view('requirements.manage', compact('scholarship', 'requirement', 'period', 'presetDocuments'));
    }

    /**
     * Menyimpan pembaruan kriteria kualifikasi beasiswa (PBI-13)
     */
    public function update(Request $request, $id)
    {
        $scholarship = $this->getScholarship($id);

        $validated = $request->validate([
            'min_gpa' => 'required|numeric|between:0.00,4.00',
            'min_semester' => 'required|integer|between:1,14',
        ], [
            'min_gpa.required' => 'IPK minimal wajib diisi.',
            'min_gpa.numeric' => 'IPK minimal harus berupa angka valid.',
            'min_gpa.between' => 'IPK minimal harus berada di antara 0.00 dan 4.00.',
            'min_semester.required' => 'Semester minimal wajib diisi.',
            'min_semester.integer' => 'Semester minimal harus berupa bilangan bulat.',
            'min_semester.between' => 'Semester minimal harus berada di antara semester 1 dan 14.',
        ]);

        $scholarship->requirement()->updateOrCreate(
            ['scholarship_id' => $scholarship->id],
            [
                'min_gpa' => $validated['min_gpa'],
                'min_semester' => $validated['min_semester'],
            ]
        );

        return redirect()
            ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'kriteria'])
            ->with('success', "Kriteria akademik untuk beasiswa '{$scholarship->name}' berhasil disimpan.");
    }

    /**
     * Menampilkan halaman kelola daftar dokumen wajib per beasiswa (PBI-14 / ED-14)
     * Terintegrasi ke antarmuka terpadu tab Dokumen (PBI-13)
     */
    public function documents($id)
    {
        return redirect()->route('requirements.edit', ['id' => $id, 'tab' => 'dokumen']);
    }

    /**
     * Menambahkan dokumen wajib baru pada beasiswa tertentu (PBI-14 / ED-14)
     */
    public function storeDocument(Request $request, $id)
    {
        $scholarship = $this->getScholarship($id);

        $validated = $request->validate([
            'document_name' => 'required|string|max:150',
            'description'   => 'nullable|string|max:255',
            'file_format'   => 'required|string|in:PDF,JPG,PDF, JPG',
            'is_mandatory'  => 'required|boolean',
        ], [
            'document_name.required' => 'Nama dokumen wajib diisi.',
            'document_name.max'      => 'Nama dokumen maksimal 150 karakter.',
            'description.max'        => 'Keterangan dokumen maksimal 255 karakter.',
            'file_format.required'   => 'Format berkas wajib dipilih.',
            'file_format.in'         => 'Format berkas harus berupa PDF, JPG, atau keduanya.',
            'is_mandatory.required'  => 'Status sifat dokumen (Wajib/Opsional) harus dipilih.',
        ]);

        // Cek apakah dokumen dengan nama yang sama sudah terdaftar di beasiswa ini
        $exists = $scholarship->requiredDocuments()
            ->whereRaw('LOWER(document_name) = ?', [strtolower(trim($validated['document_name']))])
            ->exists();

        if ($exists) {
            return redirect()
                ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'dokumen'])
                ->withErrors(['document_name' => "Dokumen '{$validated['document_name']}' sudah ada dalam daftar persyaratan beasiswa ini."])
                ->withInput();
        }

        $scholarship->requiredDocuments()->create([
            'document_name' => trim($validated['document_name']),
            'description'   => $validated['description'] ? trim($validated['description']) : null,
            'file_format'   => $validated['file_format'],
            'is_mandatory'  => (bool) $validated['is_mandatory'],
        ]);

        return redirect()
            ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'dokumen'])
            ->with('success', "Dokumen '{$validated['document_name']}' berhasil ditambahkan ke persyaratan beasiswa '{$scholarship->name}'.");
    }

    /**
     * Mengubah status dokumen antara Wajib dan Opsional (PBI-14 / ED-14)
     */
    public function toggleDocumentMandatory($id, $docId)
    {
        $scholarship = $this->getScholarship($id);
        $document = RequiredDocument::where('scholarship_id', $scholarship->id)->findOrFail($docId);

        $document->update([
            'is_mandatory' => !$document->is_mandatory,
        ]);

        $statusLabel = $document->is_mandatory ? 'Wajib' : 'Opsional';

        return redirect()
            ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'dokumen'])
            ->with('success', "Status dokumen '{$document->document_name}' berhasil diubah menjadi {$statusLabel}.");
    }

    /**
     * Menghapus dokumen dari daftar dokumen wajib beasiswa (PBI-14 / ED-14)
     */
    public function destroyDocument($id, $docId)
    {
        $scholarship = $this->getScholarship($id);
        $document = RequiredDocument::where('scholarship_id', $scholarship->id)->findOrFail($docId);
        $docName = $document->document_name;

        $document->delete();

        return redirect()
            ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'dokumen'])
            ->with('success', "Dokumen '{$docName}' berhasil dihapus dari daftar persyaratan.");
    }

    /**
     * Menampilkan halaman kelola periode dan batas waktu pendaftaran (PBI-15)
     */
    public function period($id)
    {
        return redirect()->route('requirements.edit', ['id' => $id, 'tab' => 'periode']);
    }

    /**
     * Menyimpan atau memperbarui periode dan batas waktu pendaftaran (PBI-15)
     */
    public function updatePeriod(Request $request, $id)
    {
        $scholarship = $this->getScholarship($id);

        $validated = $request->validate([
            'open_date'   => 'required|date',
            'close_date'  => 'required|date|after_or_equal:open_date',
            'is_active'   => 'required|boolean',
            'description' => 'nullable|string|max:255',
        ], [
            'open_date.required'         => 'Tanggal pembukaan pendaftaran wajib diisi.',
            'open_date.date'             => 'Format tanggal pembukaan pendaftaran tidak valid.',
            'close_date.required'        => 'Batas waktu penutupan pendaftaran wajib diisi.',
            'close_date.date'            => 'Format tanggal penutupan pendaftaran tidak valid.',
            'close_date.after_or_equal'  => 'Batas waktu penutupan pendaftaran tidak boleh lebih awal dari tanggal pembukaan.',
            'is_active.required'         => 'Status aktif periode pendaftaran wajib dipilih.',
            'description.max'            => 'Keterangan periode maksimal 255 karakter.',
        ]);

        $scholarship->registrationPeriod()->updateOrCreate(
            ['scholarship_id' => $scholarship->id],
            [
                'open_date'   => $validated['open_date'],
                'close_date'  => $validated['close_date'],
                'is_active'   => (bool) $validated['is_active'],
                'description' => $validated['description'] ? trim($validated['description']) : null,
            ]
        );

        return redirect()
            ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'periode'])
            ->with('success', "Periode pendaftaran beasiswa '{$scholarship->name}' berhasil diperbarui.");
    }

    /**
     * Mengubah cepat status aktif pendaftaran (buka / tutup manual) (PBI-15)
     */
    public function togglePeriod($id)
    {
        $scholarship = $this->getScholarship($id);

        if (!$scholarship->registrationPeriod) {
            $scholarship->registrationPeriod()->create([
                'open_date'   => now()->toDateString(),
                'close_date'  => now()->addDays(30)->toDateString(),
                'is_active'   => true,
                'description' => "Periode pendaftaran {$scholarship->name}",
            ]);
            $statusMsg = "Pendaftaran berhasil diaktifkan.";
        } else {
            $period = $scholarship->registrationPeriod;
            $period->is_active = !$period->is_active;
            $period->save();
            $statusMsg = $period->is_active
                ? "Pendaftaran berhasil dibuka kembali."
                : "Pendaftaran berhasil ditutup sementara secara manual.";
        }

        return redirect()
            ->route('requirements.edit', ['id' => $scholarship->id, 'tab' => 'periode'])
            ->with('success', $statusMsg);
    }

    /**
     * Menampilkan tampilan publik mahasiswa (Mockup Gambar 26) dengan Tab Persyaratan aktif
     */
    public function show($id)
    {
        $scholarship = $this->getScholarship($id, false);
        abort_if($scholarship->status !== 'published', 404);

        return view('requirements.show', compact('scholarship'));
    }

    /**
     * Helper: Cari scholarship atau sinkronisasi langsung dari tabel beasiswas (fitur Zidan)
     */
    protected function getScholarship($id, bool $requireOwnership = true): Scholarship
    {
        $scholarship = Scholarship::with(['requirement', 'registrationPeriod', 'requiredDocuments'])->find($id);

        if (!$scholarship) {
            $beasiswa = \App\Models\Beasiswa::find($id);
            if ($beasiswa) {
                $scholarship = Scholarship::create([
                    'id'          => $beasiswa->id,
                    'user_id'     => $beasiswa->user_id,
                    'name'        => $beasiswa->nama,
                    'organizer'   => $beasiswa->penyelenggara,
                    'description' => $beasiswa->deskripsi,
                    'level'       => $beasiswa->jenjang,
                    'category'    => $beasiswa->kategori,
                    'status'      => $beasiswa->status ?? 'published',
                    'start_date'  => $beasiswa->tanggal_buka,
                    'end_date'    => $beasiswa->tanggal_tutup,
                ]);
                $scholarship->load(['requirement', 'registrationPeriod', 'requiredDocuments']);
            } else {
                abort(404);
            }
        }

        if ($requireOwnership) {
            abort_if((int) $scholarship->user_id !== (int) auth()->id(), 403, 'Anda tidak berhak mengatur persyaratan beasiswa milik penyelenggara lain.');
        }

        return $scholarship;
    }

    /**
     * Helper: Sinkronisasi seluruh beasiswa dari Zidan ke tabel scholarships
     */
    protected function syncAllBeasiswas(): void
    {
        $beasiswas = \App\Models\Beasiswa::all();
        foreach ($beasiswas as $b) {
            Scholarship::updateOrCreate(
                ['id' => $b->id],
                [
                    'user_id'     => $b->user_id,
                    'name'        => $b->nama,
                    'organizer'   => $b->penyelenggara,
                    'description' => $b->deskripsi,
                    'level'       => $b->jenjang,
                    'category'    => $b->kategori,
                    'status'      => $b->status ?? 'published',
                    'start_date'  => $b->tanggal_buka,
                    'end_date'    => $b->tanggal_tutup,
                ]
            );
        }
    }
}
