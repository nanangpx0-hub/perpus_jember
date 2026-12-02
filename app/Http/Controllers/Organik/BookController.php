<?php

namespace App\Http\Controllers\Organik;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookController extends Controller
{
    public function __construct(private readonly BookFileService $bookFileService) {}

    /**
     * Display a listing of books with search and filters.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Book::class);

        $search = $request->query('search');
        $selectedCategory = $request->query('category_id');
        $selectedStatus = $request->query('status');
        $selectedYear = $request->query('year');
        $selectedScope = $request->query('scope', 'all');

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

        if ($selectedScope === 'mine') {
            $query->where('created_by', Auth::id());
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $years = Book::select('published_year')->distinct()->orderByDesc('published_year')->pluck('published_year');

        $totalBooks = Book::count();
        $publishedCount = Book::where('status', Book::STATUS_PUBLISHED)->count();
        $draftCount = Book::where('status', Book::STATUS_DRAFT)->count();
        $myBooksCount = Book::where('created_by', Auth::id())->count();

        return view('organik.books.index', compact(
            'books',
            'categories',
            'years',
            'search',
            'selectedCategory',
            'selectedStatus',
            'selectedYear',
            'selectedScope',
            'totalBooks',
            'publishedCount',
            'draftCount',
            'myBooksCount'
        ));
    }

    /**
     * Show form to create a new book.
     */
    public function create(): View
    {
        Gate::authorize('create', Book::class);

        $categories = Category::orderBy('name')->get();

        return view('organik.books.create', compact('categories'));
    }

    /**
     * Store a newly created book (default Draft for Organik).
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        Gate::authorize('create', Book::class);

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
                'status' => $validated['status'] ?? Book::STATUS_DRAFT,
                'file_cover' => $coverPath,
                'file_books' => $pdfPath,
                'views_count' => 0,
                'created_by' => Auth::id(),
            ]);
        });

        $statusLabel = $book->isPublished() ? 'Published' : 'Draft';

        return redirect()->route('organik.books.index')
            ->with('success', 'Buku "'.$book->name.'" berhasil disimpan dengan status '.$statusLabel.'.');
    }

    /**
     * Show detailed view of a book.
     */
    public function show(Book $book): View
    {
        Gate::authorize('view', $book);

        $book->load(['category', 'creator'])->loadCount(['readingLogs', 'favorites']);

        return view('organik.books.show', compact('book'));
    }

    /**
     * Show form to edit an existing book owned by the Organik user.
     */
    public function edit(Book $book): View
    {
        Gate::authorize('update', $book);

        $categories = Category::orderBy('name')->get();

        return view('organik.books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified book owned by the Organik user.
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        Gate::authorize('update', $book);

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

        return redirect()->route('organik.books.index')
            ->with('success', 'Data buku "'.$book->name.'" berhasil diperbarui.');
    }

    /**
     * Toggle book publication status between Draft and Published.
     */
    public function toggleStatus(Book $book): RedirectResponse
    {
        Gate::authorize('toggleStatus', $book);

        $newStatus = $book->isPublished() ? Book::STATUS_DRAFT : Book::STATUS_PUBLISHED;

        DB::transaction(function () use ($book, $newStatus) {
            $book->update(['status' => $newStatus]);
        });

        $message = $newStatus === Book::STATUS_PUBLISHED
            ? 'Buku "'.$book->name.'" berhasil dipublikasikan ke katalog.'
            : 'Publikasi buku "'.$book->name.'" dibatalkan (dikembalikan ke Draft).';

        return back()->with('success', $message);
    }

    /**
     * Remove the specified book owned by the Organik user.
     */
    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('delete', $book);

        $bookTitle = $book->name;
        $coverPath = $book->file_cover;
        $pdfPath = $book->file_books;
        $bookId = $book->id;

        DB::transaction(function () use ($book) {
            $book->delete();
        });

        $this->bookFileService->deleteIfUnused($coverPath, 'file_cover', $bookId);
        $this->bookFileService->deleteIfUnused($pdfPath, 'file_books', $bookId);

        return redirect()->route('organik.books.index')
            ->with('success', 'Buku "'.$bookTitle.'" berhasil dihapus.');
    }
}
