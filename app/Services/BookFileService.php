<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class BookFileService
{
    /**
     * Store an uploaded book cover image safely into public/uploads/covers.
     */
    public function storeCover(UploadedFile $file): string
    {
        $coverDir = public_path('uploads/covers');
        if (! File::isDirectory($coverDir)) {
            File::makeDirectory($coverDir, 0755, true);
        }

        $coverExt = $file->extension() ?: 'jpg';
        $coverFileName = time().'_'.uniqid().'.'.$coverExt;
        $file->move($coverDir, $coverFileName);

        return 'uploads/covers/'.$coverFileName;
    }

    /**
     * Store an uploaded book PDF file safely into public/uploads/books.
     */
    public function storePdf(UploadedFile $file): string
    {
        $pdfDir = public_path('uploads/books');
        if (! File::isDirectory($pdfDir)) {
            File::makeDirectory($pdfDir, 0755, true);
        }

        $pdfFileName = time().'_'.uniqid().'.pdf';
        $file->move($pdfDir, $pdfFileName);

        return 'uploads/books/'.$pdfFileName;
    }

    /**
     * Safely delete an uploaded book file only if no other book references it.
     */
    public function deleteIfUnused(?string $path, string $column, int $ignoreBookId): void
    {
        if (empty($path) || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        $stillInUse = Book::where('id', '!=', $ignoreBookId)
            ->where($column, $path)
            ->exists();

        if (! $stillInUse) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
