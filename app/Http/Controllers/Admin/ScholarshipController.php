<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScholarshipRequest;
use App\Http\Requests\UpdateScholarshipRequest;
use App\Models\Beasiswa;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Support\Facades\Storage;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Beasiswa::ownedBy(auth()->id())->latest()->paginate(10);
        $trashedCount = Beasiswa::ownedBy(auth()->id())->onlyTrashed()->count();

        return view('admin.scholarships.index', compact('scholarships', 'trashedCount'));
    }

    public function show(Beasiswa $scholarship)
    {
        $this->authorizeOwner($scholarship);

        $matchingScholarship = Scholarship::where('id', $scholarship->id)->first()
            ?? Scholarship::where('name', $scholarship->nama)->first();

        $applicantCount = $matchingScholarship
            ? ScholarshipApplication::submittedOnly()
                ->where('scholarship_id', $matchingScholarship->id)
                ->count()
            : 0;

        $matchingScholarshipId = $matchingScholarship?->id;

        return view('admin.scholarships.show', compact(
            'scholarship',
            'applicantCount',
            'matchingScholarshipId'
        ));
    }

    public function create()
    {
        $recentScholarships = Beasiswa::ownedBy(auth()->id())->latest()->take(5)->get();
        return view('admin.scholarships.create', compact('recentScholarships'));
    }

    public function store(StoreScholarshipRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Beasiswa::create($data);

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function edit(Beasiswa $scholarship)
    {
        $this->authorizeOwner($scholarship);

        $recentScholarships = Beasiswa::ownedBy(auth()->id())->latest()->take(5)->get();
        return view('admin.scholarships.edit', compact('scholarship', 'recentScholarships'));
    }

    public function update(UpdateScholarshipRequest $request, Beasiswa $scholarship)
    {
        $this->authorizeOwner($scholarship);

        $data = $request->validated();

        // Hapus poster lama jika user centang "Hapus Poster" atau upload poster baru
        if ($request->boolean('hapus_poster') || $request->hasFile('poster')) {
            if ($scholarship->poster) {
                Storage::disk('public')->delete($scholarship->poster);
            }
            $data['poster'] = null;
        }

        // Simpan poster baru jika ada
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $scholarship->update($data);

        return redirect()
            ->route('admin.scholarships.show', $scholarship)
            ->with('success', 'Data beasiswa berhasil diperbarui.');
    }

    public function destroy(Beasiswa $scholarship)
    {
        $this->authorizeOwner($scholarship);

        $scholarship->delete(); // Soft delete — data tetap ada di DB, deleted_at terisi

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'Beasiswa "' . $scholarship->nama . '" berhasil dipindahkan ke arsip beasiswa.');
    }

    /**
     * Halaman daftar beasiswa yang diarsipkan (soft deleted).
     */
    public function trashed()
    {
        $scholarships = Beasiswa::ownedBy(auth()->id())->onlyTrashed()->latest('deleted_at')->paginate(10);

        return view('admin.scholarships.trashed', compact('scholarships'));
    }

    /**
     * Memulihkan beasiswa dari tempat sampah (restore).
     */
    public function restore($id)
    {
        $scholarship = Beasiswa::onlyTrashed()->findOrFail($id);
        $this->authorizeOwner($scholarship);
        $scholarship->restore();

        return redirect()
            ->route('admin.scholarships.trashed')
            ->with('success', 'Beasiswa "' . $scholarship->nama . '" berhasil dipulihkan dari arsip!');
    }

    /**
     * Menghapus beasiswa secara permanen dari database dan membersihkan poster fisik.
     */
    public function forceDelete($id)
    {
        $scholarship = Beasiswa::onlyTrashed()->findOrFail($id);
        $this->authorizeOwner($scholarship);

        // Hapus file fisik poster dari storage jika ada
        if ($scholarship->poster) {
            Storage::disk('public')->delete($scholarship->poster);
        }

        $nama = $scholarship->nama;
        $scholarship->forceDelete();

        return redirect()
            ->route('admin.scholarships.trashed')
            ->with('success', 'Beasiswa "' . $nama . '" telah dihapus permanen dari sistem.');
    }

    protected function authorizeOwner(Beasiswa $scholarship): void
    {
        abort_if((int) $scholarship->user_id !== (int) auth()->id(), 403, 'Anda tidak memiliki akses ke beasiswa ini.');
    }
}
