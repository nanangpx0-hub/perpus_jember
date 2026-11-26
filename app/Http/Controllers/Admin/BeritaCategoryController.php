<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBeritaCategoryRequest;
use App\Http\Requests\Admin\UpdateBeritaCategoryRequest;
use App\Models\BeritaCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaCategoryController extends Controller
{
    /**
     * Display a listing of news categories with search and pagination.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $categories = BeritaCategory::withCount('beritas')
            ->search($search)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $totalCategories = BeritaCategory::count();

        return view('admin.berita_categories.index', compact('categories', 'totalCategories', 'search'));
    }

    /**
     * Store a newly created news category.
     */
    public function store(StoreBeritaCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $category = BeritaCategory::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? null,
            'description' => $validated['description'] ?? null,
            'badge_color' => $validated['badge_color'] ?? 'blue',
        ]);

        return redirect()->route('admin.berita-categories.index')
            ->with('success', 'Kategori berita "'.$category->name.'" berhasil ditambahkan.');
    }

    /**
     * Update the specified news category.
     */
    public function update(UpdateBeritaCategoryRequest $request, BeritaCategory $beritaCategory): RedirectResponse
    {
        $validated = $request->validated();

        $beritaCategory->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? null,
            'description' => $validated['description'] ?? null,
            'badge_color' => $validated['badge_color'] ?? ($beritaCategory->badge_color ?: 'blue'),
        ]);

        return redirect()->route('admin.berita-categories.index')
            ->with('success', 'Kategori berita "'.$beritaCategory->name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified news category if no news articles are linked to it.
     */
    public function destroy(BeritaCategory $beritaCategory): RedirectResponse
    {
        $linkedCount = $beritaCategory->beritas()->count();
        if ($linkedCount > 0) {
            return back()->with('error', 'Kategori "'.$beritaCategory->name.'" tidak dapat dihapus karena masih digunakan oleh '.$linkedCount.' berita.');
        }

        $name = $beritaCategory->name;
        $beritaCategory->delete();

        return redirect()->route('admin.berita-categories.index')
            ->with('success', 'Kategori berita "'.$name.'" berhasil dihapus.');
    }
}
