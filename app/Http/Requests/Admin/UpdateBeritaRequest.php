<?php

namespace App\Http\Requests\Admin;

use App\Models\Berita;
use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateBeritaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Berita|int|string|null $routeBerita */
        $routeBerita = $this->route('berita');
        if ($routeBerita instanceof Berita) {
            return (bool) $this->user()?->can('update', $routeBerita);
        }

        return (bool) $this->user()?->isStaff();
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge([
                'slug' => Str::slug((string) $this->input('slug')),
            ]);
        }

        if (! $this->filled('status')) {
            $this->merge(['status' => 'published']);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Berita|int|string|null $routeBerita */
        $routeBerita = $this->route('berita');
        $beritaId = $routeBerita instanceof Berita ? $routeBerita->id : $routeBerita;

        return [
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('beritas', 'slug')->ignore($beritaId),
            ],
            'berita_category_id' => ['nullable', 'integer', 'exists:berita_categories,id'],
            'tanggal_kegiatan' => ['required', 'date'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'narasi' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (HtmlSanitizer::toPlainText((string) $value) === '') {
                        $fail('Isi berita wajib diisi dan tidak boleh kosong.');
                    }
                },
            ],
            'status' => ['required', 'in:draft,published'],
            'foto_kegiatan' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'remove_foto' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_kegiatan.required' => 'Judul berita wajib diisi.',
            'nama_kegiatan.max' => 'Judul berita maksimal 255 karakter.',
            'slug.unique' => 'Slug URL sudah digunakan oleh berita lain.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'berita_category_id.exists' => 'Kategori berita yang dipilih tidak valid.',
            'tanggal_kegiatan.required' => 'Tanggal publikasi wajib ditentukan.',
            'tanggal_kegiatan.date' => 'Format tanggal publikasi tidak valid.',
            'excerpt.max' => 'Ringkasan berita maksimal 500 karakter.',
            'narasi.required' => 'Isi berita wajib diisi.',
            'status.required' => 'Status publikasi berita wajib dipilih.',
            'status.in' => 'Status publikasi harus Draft atau Published.',
            'foto_kegiatan.image' => 'Thumbnail berita harus berupa file gambar yang valid.',
            'foto_kegiatan.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'foto_kegiatan.max' => 'Ukuran gambar thumbnail maksimal 4MB.',
        ];
    }
}
