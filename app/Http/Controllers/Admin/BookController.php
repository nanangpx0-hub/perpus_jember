<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    public function __construct(private readonly BookFileService $bookFileService) {}

    /**
     * Display a listing of books with search and filter.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $selectedCategory = $request->query('category_id');
        $selectedStatus = $request->query('status');
        $selectedYear = $request->query('year');

        $query = Book::with(['category', 'creator'])->withCount(['readingLogs', 'favorites']);

        if (! empty($search)) {
            $query->search($search);
        }

        if (! empty($selectedCategory) && $selectedCategory !== 'all') {
            $query->where('category_id', $selectedCategory);
        }

        if (! empty($selectedStatus) && $selectedStatus !== 'all') {
            $query->where('status', $selectedStatus);
        }

        if (! empty($selectedYear) && $selectedYear !== 'all') {
            $query->where('published_year', $selectedYear);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $years = Book::select('published_year')->distinct()->orderByDesc('published_year')->pluck('published_year');

        $totalBooks = Book::count();
        $publishedCount = Book::where('status', 'published')->count();
        $draftCount = Book::where('status', 'draft')->count();

        return view('admin.books.index', compact(
            'books',
            'categories',
            'years',
            'search',
            'selectedCategory',
            'selectedStatus',
            'selectedYear',
            'totalBooks',
            'publishedCount',
            'draftCount'
        ));
    }

    /**
     * Show form to create a new book.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('categories'));
    }

    /**
     * Store a newly created book.
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $coverPath = $request->hasFile('cover')
            ? $this->bookFileService->storeCover($request->file('cover'))
            : 'assets/images/cover-buku1.jpg';

        $pdfPath = $request->hasFile('file_book')
            ? $this->bookFileService->storePdf($request->file('file_book'))
            : 'assets/file/pdf/file1.pdf';

        $book = DB::transaction(function () use ($validated, $coverPath, $pdfPath) {
            return Book::create([
                'name' => $validated['name'],
                'author' => ! empty($validated['author']) ? $validated['author'] : 'BPS Kabupaten Jember',
                'publisher' => ! empty($validated['publisher']) ? $validated['publisher'] : 'Badan Pusat Statistik Kabupaten Jember',
                'published_year' => $validated['published_year'],
                'isbn' => $validated['isbn'] ?? null,
                'category_id' => $validated['category_id'],
                'describe' => $validated['describe'],
                'status' => $validated['status'],
                'file_cover' => $coverPath,
                'file_books' => $pdfPath,
                'views_count' => 0,
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku "'.$book->name.'" berhasil ditambahkan.');
    }

    /**
     * Show detailed view of a book.
     */
    public function show(Book $book): View|JsonResponse
    {
        $book->load(['category', 'creator'])->loadCount(['readingLogs', 'favorites']);

        if (request()->wantsJson()) {
            return response()->json([
                'id' => $book->id,
                'name' => $book->name,
                'author' => $book->author,
                'publisher' => $book->publisher,
                'published_year' => $book->published_year,
                'isbn' => $book->isbn ?: '-',
                'category' => $book->category?->name ?? 'Statistik',
                'describe' => $book->describe,
                'status' => $book->status,
                'views_count' => $book->views_count,
                'cover_url' => $book->cover_url,
                'pdf_url' => $book->pdf_url,
                'read_url' => route('katalog.baca', $book),
                'created_at' => $book->created_at->format('d M Y H:i'),
            ]);
        }

        $recentReads = $book->readingLogs()->with('user')->latest()->take(5)->get();

        return view('admin.books.show', compact('book', 'recentReads'));
    }

    /**
     * Show form to edit an existing book.
     */
    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified book.
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $validated = $request->validated();
        $oldCover = $book->file_cover;
        $oldPdf = $book->file_books;
        $newCover = $oldCover;
        $newPdf = $oldPdf;

        if ($request->hasFile('cover')) {
            $newCover = $this->bookFileService->storeCover($request->file('cover'));
        }

        if ($request->hasFile('file_book')) {
            $newPdf = $this->bookFileService->storePdf($request->file('file_book'));
        }

        DB::transaction(function () use ($book, $validated, $newCover, $newPdf) {
            $book->name = $validated['name'];
            $book->author = ! empty($validated['author']) ? $validated['author'] : 'BPS Kabupaten Jember';
            $book->publisher = ! empty($validated['publisher']) ? $validated['publisher'] : 'Badan Pusat Statistik Kabupaten Jember';
            $book->published_year = $validated['published_year'];
            $book->isbn = $validated['isbn'] ?? null;
            $book->category_id = $validated['category_id'];
            $book->describe = $validated['describe'];
            $book->status = $validated['status'];
            $book->file_cover = $newCover;
            $book->file_books = $newPdf;
            $book->save();
        });

        if ($newCover !== $oldCover) {
            $this->bookFileService->deleteIfUnused($oldCover, 'file_cover', $book->id);
        }

        if ($newPdf !== $oldPdf) {
            $this->bookFileService->deleteIfUnused($oldPdf, 'file_books', $book->id);
        }

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku "'.$book->name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified book.
     */
    public function destroy(Book $book): RedirectResponse
    {
        $bookTitle = $book->name;
        $coverPath = $book->file_cover;
        $pdfPath = $book->file_books;
        $bookId = $book->id;

        DB::transaction(function () use ($book) {
            $book->delete();
        });

        $this->bookFileService->deleteIfUnused($coverPath, 'file_cover', $bookId);
        $this->bookFileService->deleteIfUnused($pdfPath, 'file_books', $bookId);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku "'.$bookTitle.'" berhasil dihapus.');
    }
}
