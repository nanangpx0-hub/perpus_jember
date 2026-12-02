<?php

namespace App\Http\Controllers\Organik;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Organik dashboard with publication summaries and recent activity.
     */
    public function index(): View
    {
        $userId = Auth::id();

        $totalBooks = Book::count();
        $publishedBooks = Book::where('status', Book::STATUS_PUBLISHED)->count();
        $draftBooks = Book::where('status', Book::STATUS_DRAFT)->count();
        $totalViews = (int) Book::where('status', Book::STATUS_PUBLISHED)->sum('views_count');

        $totalBeritas = Berita::count();
        $publishedBeritas = Berita::where('status', Berita::STATUS_PUBLISHED)->count();
        $draftBeritas = Berita::where('status', Berita::STATUS_DRAFT)->count();

        $myBooksCount = Book::where('created_by', $userId)->count();
        $myPublishedBooksCount = Book::where('created_by', $userId)
            ->where('status', Book::STATUS_PUBLISHED)
            ->count();
        $myDraftBooksCount = Book::where('created_by', $userId)
            ->where('status', Book::STATUS_DRAFT)
            ->count();

        $myBeritasCount = Berita::where('user_id', $userId)->count();
        $myPublishedBeritasCount = Berita::where('user_id', $userId)
            ->where('status', Berita::STATUS_PUBLISHED)
            ->count();
        $myDraftBeritasCount = Berita::where('user_id', $userId)
            ->where('status', Berita::STATUS_DRAFT)
            ->count();

        $recentBooks = Book::with(['category', 'creator'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentBeritas = Berita::with(['category', 'author'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentActivities = collect()
            ->merge($recentBooks->map(fn (Book $book) => [
                'type' => 'book',
                'title' => $book->name,
                'category' => $book->category?->name ?? 'Statistik',
                'status' => $book->status,
                'actor' => $book->creator?->name ?? 'Administrator',
                'is_mine' => (int) $book->created_by === (int) $userId,
                'updated_at' => $book->updated_at ?? $book->created_at,
                'url' => route('organik.books.show', $book),
            ]))
            ->merge($recentBeritas->map(fn (Berita $berita) => [
                'type' => 'berita',
                'title' => $berita->nama_kegiatan,
                'category' => $berita->category?->name ?? 'Berita',
                'status' => $berita->status,
                'actor' => $berita->author?->name ?? 'Administrator',
                'is_mine' => (int) $berita->user_id === (int) $userId,
                'updated_at' => $berita->updated_at ?? $berita->created_at,
                'url' => route('organik.berita.show', $berita),
            ]))
            ->sortByDesc('updated_at')
            ->take(8)
            ->values();

        $categoryStats = Category::withCount([
            'books' => fn ($query) => $query->where('status', Book::STATUS_PUBLISHED),
        ])->orderByDesc('books_count')->take(6)->get();

        return view('organik.dashboard.index', compact(
            'totalBooks',
            'publishedBooks',
            'draftBooks',
            'totalViews',
            'totalBeritas',
            'publishedBeritas',
            'draftBeritas',
            'myBooksCount',
            'myPublishedBooksCount',
            'myDraftBooksCount',
            'myBeritasCount',
            'myPublishedBeritasCount',
            'myDraftBeritasCount',
            'recentBooks',
            'recentBeritas',
            'recentActivities',
            'categoryStats'
        ));
    }
}
