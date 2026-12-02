<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Book;
use App\Models\Category;
use App\Models\Contributor;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the landing page with statistics, featured books, and latest published news.
     */
    public function index(): View
    {
        $featuredBooks = Book::with('category')
            ->published()
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::withCount([
            'books' => fn ($query) => $query->where('status', 'published'),
        ])->get();

        $totalBooks = Book::published()->count();
        $totalCategories = Category::count();
        $bookRecomended = Book::published()
            ->orderByDesc('views_count')
            ->take(1)
            ->get();

        $latestBeritas = Berita::with('category')
            ->published()
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $contributors = Contributor::orderBy('id')->get();

        return view('welcome', compact(
            'featuredBooks',
            'categories',
            'totalBooks',
            'totalCategories',
            'bookRecomended',
            'latestBeritas',
            'contributors'
        ));
    }
}
