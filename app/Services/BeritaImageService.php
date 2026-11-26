<?php

namespace App\Services;

use App\Models\Berita;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BeritaImageService
{
    /**
     * Store an uploaded thumbnail image safely on the public storage disk.
     */
    public function store(UploadedFile $file): string
    {
        return Storage::disk('public')->putFile('berita', $file);
    }

    /**
     * Delete an image file safely only if no other Berita record references it.
     */
    public function deleteIfUnused(?string $path, ?int $ignoreBeritaId = null): void
    {
        if (empty($path) || $this->isDefaultOrExternal($path)) {
            return;
        }

        $isStillUsed = Berita::query()
            ->when($ignoreBeritaId, fn ($query) => $query->where('id', '!=', $ignoreBeritaId))
            ->where('foto_kegiatan', $path)
            ->exists();

        if ($isStillUsed) {
            return;
        }

        $normalized = $this->normalizeStoragePath($path);

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);

            return;
        }

        // Legacy uploads in public/uploads/berita/
        if (str_starts_with($path, 'uploads/berita/')) {
            $legacyFullPath = public_path($path);
            if (File::exists($legacyFullPath)) {
                File::delete($legacyFullPath);
            }
        }
    }

    /**
     * Determine whether the stored path is a shared static asset or external URL.
     */
    private function isDefaultOrExternal(string $path): bool
    {
        return str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, 'assets/');
    }

    /**
     * Normalize paths that may be prefixed with "storage/".
     */
    private function normalizeStoragePath(string $path): string
    {
        return str_starts_with($path, 'storage/')
            ? substr($path, strlen('storage/'))
            : $path;
    }
}
