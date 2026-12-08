<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\User;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $query = Beasiswa::aktif()->filter($request->only(['q', 'batas_waktu', 'jenjang', 'pendanaan']));

        switch ($request->query('urutan')) {
            case 'terbaru':
                $query->latest();
                break;
            case 'deadline':
                $query->orderBy('tanggal_tutup');
                break;
            default:
                if ($keyword !== '') {
                    $query->orderByRaw(
                        'CASE WHEN nama LIKE ? THEN 0 ELSE 1 END',
                        ['%' . $keyword . '%']
                    );
                }
                $query->orderBy('id');
        }

        $beasiswas = $query->paginate(12)->withQueryString();
        $bookmarkedIds = $request->user()?->role === User::ROLE_STUDENT
            ? $request->user()->favoriteBeasiswas()
                ->whereIn('beasiswas.id', $beasiswas->getCollection()->modelKeys())
                ->pluck('beasiswas.id')->all()
            : [];
        $filter = collect($request->only(['batas_waktu', 'jenjang', 'pendanaan']))->filter()->isNotEmpty();
        return view('beasiswa.index', compact('beasiswas', 'keyword', 'filter', 'bookmarkedIds'));
    }

    /**
     * PBI-20 & PBI-21: Halaman detail beasiswa dengan pengecekan kesesuaian profil mahasiswa
     */
    public function show(Beasiswa $beasiswa)
    {
        return redirect()->route('student.scholarships.show', $beasiswa->id);
    }
}
