<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->student($request);
        $beasiswas = $user->favoriteBeasiswas()
            ->where('status', 'published')
            ->latest('beasiswa_favorites.created_at')
            ->paginate(12);
        $bookmarkedIds = $beasiswas->getCollection()->modelKeys();

        return view('beasiswa.favorites', compact('beasiswas', 'bookmarkedIds'));
    }

    public function store(Request $request, Beasiswa $beasiswa): RedirectResponse|JsonResponse
    {
        $user = $this->student($request);
        abort_if($beasiswa->status !== 'published', 404);
        $user->favoriteBeasiswas()->syncWithoutDetaching([$beasiswa->id]);

        if ($request->expectsJson()) {
            return response()->json(['saved' => true]);
        }

        return back()->with('status', 'Beasiswa ditambahkan ke bookmark.');
    }

    public function destroy(Request $request, Beasiswa $beasiswa): RedirectResponse|JsonResponse
    {
        $this->student($request)->favoriteBeasiswas()->detach($beasiswa->id);

        if ($request->expectsJson()) {
            return response()->json(['saved' => false]);
        }

        return back()->with('status', $beasiswa->nama . ' berhasil dihapus');
    }

    private function student(Request $request): User
    {
        abort_unless($request->user()?->role === User::ROLE_STUDENT, 403);

        return $request->user();
    }
}
