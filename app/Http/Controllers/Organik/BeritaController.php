<?php

namespace App\Http\Controllers\Organik;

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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct(private readonly BeritaImageService $imageService) {}

    /**
     * Display a listing of news and activities with search and filters.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Berita::class);

        $search = $request->query('search');
        $selectedCategory = $request->query('category_id', 'all');
        $selectedStatus = $request->query('status', 'all');
        $selectedYear = $request->query('year', 'all');
        $selectedScope = $request->query('scope', 'all');

        $query = Berita::with(['category', 'author'])
            ->search($search)
            ->filterCategory($selectedCategory)
            ->filterStatus($selectedStatus)
            ->filterYear($selectedYear);

        if ($selectedScope === 'mine') {
            $query->where('user_id', Auth::id());
        }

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
        $myBeritaCount = Berita::where('user_id', Auth::id())->count();

        return view('organik.berita.index', compact(
            'beritas',
            'categories',
            'years',
            'search',
            'selectedCategory',
            'selectedStatus',
            'selectedYear',
            'selectedScope',
            'totalBerita',
            'publishedCount',
            'draftCount',
            'myBeritaCount'
        ));
    }

    /**
     * Show the form for creating a new news/activity.
     */
    public function create(): View
    {
        Gate::authorize('create', Berita::class);

        $categories = BeritaCategory::orderBy('name')->get();

        return view('organik.berita.create', compact('categories'));
    }

    /**
     * Store a newly created news/activity in storage.
     */
    public function store(StoreBeritaRequest $request): RedirectResponse
    {
        Gate::authorize('create', Berita::class);

        $validated = $request->validated();

        $fotoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $this->imageService->store($request->file('foto_kegiatan'));
        }

        $berita = DB::transaction(function () use ($validated, $fotoPath) {
            return Berita::create([
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'slug' => $validated['slug'] ?? null,
                'berita_category_id' => $validated['berita_category_id'] ?? null,
                'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
                'excerpt' => $validated['excerpt'] ?? null,
                'narasi' => HtmlSanitizer::sanitize($validated['narasi']),
                'status' => $validated['status'] ?? Berita::STATUS_DRAFT,
                'foto_kegiatan' => $fotoPath,
                'user_id' => Auth::id(),
            ]);
        });

        $statusLabel = $berita->isPublished() ? 'Published' : 'Draft';

        return redirect()->route('organik.berita.index')
            ->with('success', 'Berita "'.$berita->nama_kegiatan.'" berhasil disimpan dengan status '.$statusLabel.'.');
    }

    /**
     * Display the specified news/activity preview.
     */
    public function show(Berita $berita): View
    {
        Gate::authorize('view', $berita);

        $berita->load(['category', 'author']);

        return view('organik.berita.show', compact('berita'));
    }

    /**
     * Show the form for editing the specified news/activity owned by Organik.
     */
    public function edit(Berita $berita): View
    {
        Gate::authorize('update', $berita);

        $categories = BeritaCategory::orderBy('name')->get();

        return view('organik.berita.edit', compact('berita', 'categories'));
    }

    /**
     * Update the specified news/activity owned by Organik.
     */
    public function update(UpdateBeritaRequest $request, Berita $berita): RedirectResponse
    {
        Gate::authorize('update', $berita);

        $validated = $request->validated();
        $oldFoto = $berita->foto_kegiatan;
        $newFoto = $oldFoto;

        if ($request->hasFile('foto_kegiatan')) {
            $newFoto = $this->imageService->store($request->file('foto_kegiatan'));
        } elseif ($request->boolean('remove_foto')) {
            $newFoto = null;
        }

        DB::transaction(function () use ($berita, $validated, $newFoto) {
            $berita->update([
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'slug' => $validated['slug'] ?? null,
                'berita_category_id' => $validated['berita_category_id'] ?? null,
                'tanggal_kegiatan' => $validated['tanggal_kegiatan'],
                'excerpt' => $validated['excerpt'] ?? null,
                'narasi' => HtmlSanitizer::sanitize($validated['narasi']),
                'status' => $validated['status'] ?? Berita::STATUS_DRAFT,
                'foto_kegiatan' => $newFoto,
            ]);
        });

        if ($newFoto !== $oldFoto) {
            $this->imageService->deleteIfUnused($oldFoto, $berita->id);
        }

        return redirect()->route('organik.berita.index')
            ->with('success', 'Berita "'.$berita->nama_kegiatan.'" berhasil diperbarui.');
    }

    /**
     * Toggle news publication status between Draft and Published.
     */
    public function toggleStatus(Berita $berita): RedirectResponse
    {
        Gate::authorize('toggleStatus', $berita);

        $newStatus = $berita->isPublished() ? Berita::STATUS_DRAFT : Berita::STATUS_PUBLISHED;

        DB::transaction(function () use ($berita, $newStatus) {
            $berita->update(['status' => $newStatus]);
        });

        $message = $newStatus === Berita::STATUS_PUBLISHED
            ? 'Berita "'.$berita->nama_kegiatan.'" berhasil dipublikasikan.'
            : 'Publikasi berita "'.$berita->nama_kegiatan.'" dibatalkan (dikembalikan ke Draft).';

        return back()->with('success', $message);
    }

    /**
     * Remove the specified news/activity owned by Organik.
     */
    public function destroy(Berita $berita): RedirectResponse
    {
        Gate::authorize('delete', $berita);

        $judul = $berita->nama_kegiatan;
        $fotoPath = $berita->foto_kegiatan;
        $beritaId = $berita->id;

        DB::transaction(function () use ($berita) {
            $berita->delete();
        });

        $this->imageService->deleteIfUnused($fotoPath, $beritaId);

        return redirect()->route('organik.berita.index')
            ->with('success', 'Berita "'.$judul.'" berhasil dihapus.');
    }
}
