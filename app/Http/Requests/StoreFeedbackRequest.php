<?php

namespace App\Http\Requests;

use App\Models\Feedback;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['nullable', 'email', 'max:150'],
            'category' => ['required', 'string', Rule::in(array_keys(Feedback::CATEGORIES))],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 2 karakter.',
            'name.max' => 'Nama maksimal 120 karakter.',
            'email.email' => 'Format alamat email tidak valid.',
            'category.required' => 'Pilih kategori masukan.',
            'category.in' => 'Kategori masukan tidak valid.',
            'rating.required' => 'Pilih penilaian bintang untuk website.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'message.required' => 'Pesan atau saran wajib diisi.',
            'message.min' => 'Pesan minimal terdiri dari 5 karakter.',
            'message.max' => 'Pesan maksimal 2000 karakter.',
        ];
    }
}
