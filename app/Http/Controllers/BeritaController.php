<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\BeritaCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Display a paginated listing of published news and activities with search and filter.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $selectedCategory = $request->query('kategori', 'all');
        $selectedYear = $request->query('tahun', 'all');
        $sort = $request->query('sort', 'terbaru');

        $query = Berita::with('category')
            ->published()
            ->search($search)
            ->filterCategory($selectedCategory)
            ->filterYear($selectedYear);

        switch ($sort) {
            case 'terlama':
                $query->orderBy('tanggal_kegiatan', 'asc')->orderBy('id', 'asc');
                break;
            case 'judul_asc':
                $query->orderBy('nama_kegiatan', 'asc');
                break;
            case 'judul_desc':
                $query->orderBy('nama_kegiatan', 'desc');
                break;
            case 'terbaru':
            default:
                $query->orderBy('tanggal_kegiatan', 'desc')->orderBy('id', 'desc');
                break;
        }

        $berita = $query->paginate(6)->withQueryString();

        $categories = BeritaCategory::withCount([
            'beritas' => fn ($q) => $q->published(),
        ])->orderBy('name')->get();

        $years = Berita::published()
            ->select('tanggal_kegiatan')
            ->get()
            ->map(fn (Berita $b) => $b->tanggal_kegiatan ? (string) $b->tanggal_kegiatan->year : null)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $recentBerita = Berita::with('category')
            ->published()
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $totalBerita = Berita::published()->count();

        return view('guest.pages.berita.index', compact(
            'berita',
            'categories',
            'years',
            'recentBerita',
            'search',
            'selectedCategory',
            'selectedYear',
            'sort',
            'totalBerita'
        ));
    }

    /**
     * Display the specified published news / activity detail by slug.
     */
    public function show(Berita $berita): View
    {
        abort_if(! $berita->isPublished(), 404);

        $berita->load('category');

        $relatedQuery = Berita::with('category')
            ->published()
            ->where('id', '!=', $berita->id);

        if ($berita->berita_category_id) {
            $relatedQuery->orderByRaw('CASE WHEN berita_category_id = ? THEN 0 ELSE 1 END', [$berita->berita_category_id]);
        }

        $relatedBerita = $relatedQuery
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('guest.pages.berita.show', compact('berita', 'relatedBerita'));
    }
}
