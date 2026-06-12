<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:articles,slug',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'content'          => 'required|string',
            'author'           => 'required|string|max:100',
            'meta_title'       => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'is_featured'      => 'boolean',
            'published_at'     => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Pilih kategori',
            'category_id.exists'   => 'Kategori tidak valid',
            'title.required'       => 'Judul artikel harus diisi',
            'content.required'     => 'Konten artikel harus diisi',
            'author.required'      => 'Penulis harus diisi',
            'image.image'          => 'File harus berupa gambar',
            'image.max'            => 'Ukuran gambar maksimal 2MB',
        ];
    }
}
