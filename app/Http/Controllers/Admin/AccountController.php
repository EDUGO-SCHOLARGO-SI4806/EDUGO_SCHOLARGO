<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrganizerDocumentType;
use App\Http\Controllers\Controller;
use App\Models\OrganizerDocument;
use App\Models\OrganizerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * PBI-04 + PBI-05: daftar akun dengan cari dan filter.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(array_keys(User::ROLE_LABELS))],
            'status' => ['nullable', Rule::in(array_keys(User::STATUS_LABELS))],
        ]);

        $accounts = User::query()
            ->with('organizerProfile')
            ->when($filters['q'] ?? null, function ($query, $q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->whereHas(
                'organizerProfile',
                fn ($p) => $p->where('verification_status', $status)
            ))
            ->orderByDesc('created_at')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.accounts.index', [
            'accounts' => $accounts,
            'filters' => $filters,
            'hasFilter' => collect($filters)->filter()->isNotEmpty(),
            'pendingCount' => OrganizerProfile::where('verification_status', OrganizerProfile::STATUS_PENDING)->count(),
        ]);
    }

    /**
     * PBI-04: detail akun (+ dokumen untuk PBI-06).
     */
    public function show(User $user)
    {
        $user->load('organizerProfile.documents', 'organizerProfile.reviewer');

        return view('admin.accounts.show', [
            'account' => $user,
            'profile' => $user->organizerProfile,
            'types' => OrganizerDocumentType::cases(),
        ]);
    }

    /**
     * PBI-06: lihat dokumen (disimpan di penyimpanan privat).
     */
    public function document(OrganizerDocument $document)
    {
        abort_unless(Storage::disk('local')->exists($document->path), 404);

        return Storage::disk('local')->response($document->path, $document->original_name);
    }

    /**
     * PBI-06: setujui satu akun.
     */
    public function approve(Request $request, User $user)
    {
        $profile = $this->organizerProfile($user);

        if (! $profile->isPending()) {
            return back()->with('error', 'Akun ini sudah diproses sebelumnya.');
        }

        if (! $this->hasCompleteDocuments($profile)) {
            return back()->with('error', 'Dokumen belum lengkap, akun belum bisa disetujui.');
        }

        $profile->approve($request->user());

        return redirect()->route('admin.accounts.show', $user)
            ->with('status', 'Akun penyelenggara berhasil disetujui.');
    }

    /**
     * PBI-06: tolak akun, catatan wajib.
     */
    public function reject(Request $request, User $user)
    {
        $profile = $this->organizerProfile($user);

        if (! $profile->isPending()) {
            return back()->with('error', 'Akun ini sudah diproses sebelumnya.');
        }

        $data = $request->validate([
            'note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'note.required' => 'Catatan penolakan wajib diisi.',
            'note.min' => 'Catatan penolakan minimal 5 karakter.',
            'note.max' => 'Catatan penolakan maksimal 500 karakter.',
        ]);

        $profile->reject($request->user(), $data['note']);

        return redirect()->route('admin.accounts.show', $user)
            ->with('status', 'Akun penyelenggara ditolak dengan catatan.');
    }

    /**
     * BARU: cabut persetujuan akun yang sudah Disetujui. Status menjadi Ditolak + alasan.
     */
    public function revoke(Request $request, User $user)
    {
        $profile = $this->organizerProfile($user);

        if (! $profile->isApproved()) {
            return back()->with('error', 'Hanya akun yang sudah disetujui yang bisa dicabut.');
        }

        $data = $request->validate([
            'note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'note.required' => 'Alasan pencabutan wajib diisi.',
            'note.min' => 'Alasan pencabutan minimal 5 karakter.',
            'note.max' => 'Alasan pencabutan maksimal 500 karakter.',
        ]);

        $profile->reject($request->user(), 'Persetujuan dicabut: '.$data['note']);

        return redirect()->route('admin.accounts.show', $user)
            ->with('status', 'Persetujuan akun penyelenggara berhasil dicabut.');
    }

    /**
     * BARU: setujui banyak akun sekaligus (dipakai setelah filter di PBI-05).
     * Akun yang bukan Menunggu atau dokumennya belum lengkap dilewati.
     */
    public function bulkApprove(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:users,id'],
        ], [
            'ids.required' => 'Pilih minimal satu akun untuk disetujui.',
            'ids.min' => 'Pilih minimal satu akun untuk disetujui.',
        ]);

        $approved = 0;
        $skipped = 0;

        $users = User::with('organizerProfile.documents')->whereIn('id', $data['ids'])->get();

        foreach ($users as $user) {
            $profile = $user->organizerProfile;

            if ($user->isOrganizer() && $profile && $profile->isPending() && $this->hasCompleteDocuments($profile)) {
                $profile->approve($request->user());
                $approved++;
            } else {
                $skipped++;
            }
        }

        $message = "{$approved} akun penyelenggara berhasil disetujui.";

        if ($skipped > 0) {
            $message .= " {$skipped} akun dilewati (bukan status Menunggu atau dokumen belum lengkap).";
        }

        return back()->with($approved > 0 ? 'status' : 'error', $message);
    }

    private function organizerProfile(User $user): OrganizerProfile
    {
        $user->load('organizerProfile.documents');

        abort_unless($user->isOrganizer() && $user->organizerProfile, 404);

        return $user->organizerProfile;
    }

    private function hasCompleteDocuments(OrganizerProfile $profile): bool
    {
        return $profile->documents->count() >= count(OrganizerDocumentType::cases());
    }
}