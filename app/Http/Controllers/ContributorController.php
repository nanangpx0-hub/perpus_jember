<?php

namespace App\Http\Controllers;

use App\Models\Contributor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class ContributorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $query = Contributor::query();

        if (! empty($search)) {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('contact_person', 'like', "%{$term}%");
            });
        }

        $contributor = $query->latest()->get();

        $totalContributor = Contributor::count();

        return view('admin.contributors.index', compact('contributor', 'totalContributor', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'foto_url' => ['required', 'image', 'mimes:jpeg,jpg,webp', 'max:20480'],
                'name' => ['required', 'string', 'max:255'],
                'contact_person' => ['required', 'email', 'max:255'],
            ],
            [
                'foto_url.required' => 'Foto wajib diupload.',
                'foto_url.image' => 'File foto harus berupa gambar.',
                'foto_url.mimes' => 'Format foto harus JPEG, JPG, atau WebP.',
                'foto_url.max' => 'Ukuran foto maksimal 20 MB.',
                'name.required' => 'Nama wajib diisi.',
                'contact_person.required' => 'Contact person wajib diisi.',
                'contact_person.email' => 'Format email contact person tidak valid.',
            ]
        );

        $data = [
            'name' => $validated['name'],
            'contact_person' => $validated['contact_person'],
        ];

        if ($request->hasFile('foto_url')) {
            $data['foto_url'] = $this->storeFoto($request->file('foto_url'));
        }

        Contributor::create($data);

        return redirect()
            ->route('admin.contributor.index')
            ->with('success', 'Contributor berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $contributor = Contributor::findOrFail($id);

        $validated = $request->validate(
            [
                'foto_url' => ['nullable', 'image', 'mimes:jpeg,jpg,webp', 'max:20480'],
                'name' => ['required', 'string', 'max:255'],
                'contact_person' => ['required', 'email', 'max:255'],
            ],
            [
                'foto_url.image' => 'File foto harus berupa gambar.',
                'foto_url.mimes' => 'Format foto harus JPEG, JPG, atau WebP.',
                'foto_url.max' => 'Ukuran foto maksimal 20 MB.',
                'name.required' => 'Nama wajib diisi.',
                'contact_person.required' => 'Contact person wajib diisi.',
                'contact_person.email' => 'Format email contact person tidak valid.',
            ]
        );

        $data = [
            'name' => $validated['name'],
            'contact_person' => $validated['contact_person'],
        ];

        if ($request->hasFile('foto_url')) {
            $newFotoPath = $this->storeFoto($request->file('foto_url'));
            $this->deleteFoto($contributor->foto_url);
            $data['foto_url'] = $newFotoPath;
        }

        $contributor->update($data);

        return redirect()
            ->route('admin.contributor.index')
            ->with('success', 'Contributor berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $contributor = Contributor::findOrFail($id);
        $this->deleteFoto($contributor->foto_url);
        $contributor->delete();

        return redirect()
            ->route('admin.contributor.index')
            ->with('success', 'Contributor berhasil dihapus.');
    }

    /**
     * Resize, encode to WebP, and store the contributor photo on the public disk.
     */
    private function storeFoto(UploadedFile $file): string
    {
        $image = Image::read($file);
        $image->scaleDown(width: 800, height: 800);
        $filename = Str::uuid().'.webp';
        $encoded = $image->toWebp(75);
        $path = 'uploads/contributors/'.$filename;

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    /**
     * Delete an existing contributor photo from the public disk if present.
     */
    private function deleteFoto(?string $path): void
    {
        if (! empty($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
