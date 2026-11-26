<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBeritaRequest;
use App\Http\Requests\Admin\UpdateBeritaRequest;
use App\Models\Berita;
use App\Models\BeritaCategory;
use App\Services\BeritaImageService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct(private readonly BeritaImageService $imageService) {}

    /**
     * Display a listing of news and activities with search, category, status, and year filters.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $selectedCategory = $request->query('category_id', 'all');
        $selectedStatus = $request->query('status', 'all');
        $selectedYear = $request->query('year', 'all');

        $query = Berita::with('category')
            ->search($search)
            ->filterCategory($selectedCategory)
            ->filterStatus($selectedStatus)
            ->filterYear($selectedYear);

        $beritas = $query->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = BeritaCategory::orderBy('name')->get();

        $years = Berita::select('tanggal_kegiatan')
            ->get()
            ->map(fn (Berita $b) => $b->tanggal_kegiatan ? (string) $b->tanggal_kegiatan->year : null)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $totalBerita = Berita::count();
        $publishedCount = Berita::where('status', Berita::STATUS_PUBLISHED)->count();
        $draftCount = Berita::where('status', Berita::STATUS_DRAFT)->count();
        $thisMonthCount = Berita::whereBetween('tanggal_kegiatan', [
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
        ])->count();

        return view('admin.berita.index', compact(
            'beritas',
            'categories',
            'years',
            'search',
            'selectedCategory',
            'selectedStatus',
            'selectedYear',
            'totalBerita',
            'publishedCount',
            'draftCount',
            'thisMonthCount'
        ));
    }

    /**
     * Show the form for creating a new news/activity.
     */
    public function create(): View
    {
        $categories = BeritaCategory::orderBy('name')->get();

        return view('admin.berita.create', compact('categories'));
    }

    /**
     * Store a newly created news/activity in storage.
     */
    public function store(StoreBeritaRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $fotoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $this->imageService->store($request->file('foto_kegiatan'));
        }

        $berita = Berita::create([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'slug' => $validated['slug'] ?? null,
            'berita_category_id' => $validated['berita_category_id'] ?? null,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
            'excerpt' => $validated['excerpt'] ?? null,
            'narasi' => HtmlSanitizer::sanitize($validated['narasi']),
            'status' => $validated['status'] ?? Berita::STATUS_PUBLISHED,
            'foto_kegiatan' => $fotoPath,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita "'.$berita->nama_kegiatan.'" berhasil ditambahkan.');
    }

    /**
     * Display the specified news/activity preview for administrators.
     */
    public function show(Berita $berita): View
    {
        $berita->load(['category', 'author']);

        return view('admin.berita.show', compact('berita'));
    }

    /**
     * Show the form for editing the specified news/activity.
     */
    public function edit(Berita $berita): View
    {
        $categories = BeritaCategory::orderBy('name')->get();

        return view('admin.berita.edit', compact('berita', 'categories'));
    }

    /**
     * Update the specified news/activity in storage.
     */
    public function update(UpdateBeritaRequest $request, Berita $berita): RedirectResponse
    {
        $validated = $request->validated();
        $oldFoto = $berita->foto_kegiatan;
        $newFoto = $oldFoto;

        if ($request->hasFile('foto_kegiatan')) {
            $newFoto = $this->imageService->store($request->file('foto_kegiatan'));
            $this->imageService->deleteIfUnused($oldFoto, $berita->id);
        } elseif ($request->boolean('remove_foto')) {
            $this->imageService->deleteIfUnused($oldFoto, $berita->id);
            $newFoto = null;
        }

        $berita->update([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'slug' => $validated['slug'] ?? null,
            'berita_category_id' => $validated['berita_category_id'] ?? null,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
            'excerpt' => $validated['excerpt'] ?? null,
            'narasi' => HtmlSanitizer::sanitize($validated['narasi']),
            'status' => $validated['status'] ?? Berita::STATUS_PUBLISHED,
            'foto_kegiatan' => $newFoto,
        ]);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita "'.$berita->nama_kegiatan.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified news/activity from storage.
     */
    public function destroy(Berita $berita): RedirectResponse
    {
        $judul = $berita->nama_kegiatan;
        $fotoPath = $berita->foto_kegiatan;
        $beritaId = $berita->id;

        $berita->delete();
        $this->imageService->deleteIfUnused($fotoPath, $beritaId);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita "'.$judul.'" berhasil dihapus.');
    }
}
