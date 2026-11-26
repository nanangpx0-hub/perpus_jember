<?php

namespace App\Http\Requests\Admin;

use App\Models\BeritaCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateBeritaCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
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
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var BeritaCategory|int|string|null $routeCategory */
        $routeCategory = $this->route('beritaCategory');
        $categoryId = $routeCategory instanceof BeritaCategory ? $routeCategory->id : $routeCategory;

        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('berita_categories', 'name')->ignore($categoryId)],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('berita_categories', 'slug')->ignore($categoryId)],
            'description' => ['nullable', 'string', 'max:500'],
            'badge_color' => ['nullable', Rule::in(array_keys(BeritaCategory::BADGE_COLORS))],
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
            'name.required' => 'Nama kategori berita wajib diisi.',
            'name.max' => 'Nama kategori maksimal 120 karakter.',
            'name.unique' => 'Nama kategori berita sudah ada.',
            'slug.unique' => 'Slug kategori berita sudah digunakan.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'description.max' => 'Deskripsi kategori maksimal 500 karakter.',
            'badge_color.in' => 'Warna label kategori tidak valid.',
        ];
    }
}
