<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isStaff();
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->filled('status')) {
            $this->merge([
                'status' => $this->user()?->isOrganik() ? Book::STATUS_DRAFT : Book::STATUS_PUBLISHED,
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'published_year' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'isbn' => ['nullable', 'string', 'max:50'],
            'category_id' => ['required', 'exists:categories,id'],
            'describe' => ['required', 'string'],
            'status' => ['required', 'in:published,draft'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'file_book' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:51200'],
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
            'name.required' => 'Judul buku wajib diisi.',
            'category_id.required' => 'Pilih kategori buku.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'published_year.required' => 'Tahun terbit wajib diisi.',
            'describe.required' => 'Deskripsi / sinopsis buku wajib diisi.',
            'status.in' => 'Status publikasi harus Draft atau Published.',
            'cover.image' => 'File sampul harus berupa gambar (JPG, PNG, WEBP).',
            'cover.mimes' => 'Format gambar sampul harus JPG, JPEG, PNG, atau WEBP.',
            'file_book.mimes' => 'File buku harus berupa format PDF.',
            'file_book.mimetypes' => 'File buku harus berupa dokumen PDF yang valid.',
        ];
    }
}
