<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form tambah & edit artikel blog.
 */
class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $id = $this->route('blog')?->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'alpha_dash', Rule::unique('blogs', 'slug')->ignore($id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string', 'min:20'],
            'published_at' => ['required', 'date'],
            'read_time' => ['nullable', 'integer', 'min:1', 'max:120'],
            'variant' => ['required', Rule::in(['rings', 'bars', 'arrow', 'lines', 'dots'])],
            'cover_image' => ['nullable', ...PortfolioRequest::IMAGE_RULES],
            'remove_cover' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'category_id' => 'kategori',
            'excerpt' => 'ringkasan',
            'content' => 'isi artikel',
            'published_at' => 'tanggal publikasi',
            'read_time' => 'waktu baca',
            'cover_image' => 'gambar sampul',
        ];
    }

    public function messages(): array
    {
        return ['cover_image.max' => 'Ukuran gambar sampul maksimal 5MB.'];
    }
}
