<?php

namespace App\Http\Requests;

use App\Models\Portfolio;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form tambah & edit portofolio.
 */
class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** Aturan gambar: wajib berupa gambar, maksimal 5MB (5120 KB). */
    public const IMAGE_RULES = ['image', 'mimes:jpg,jpeg,png,webp,avif,gif', 'max:5120'];

    public function rules(): array
    {
        $id = $this->route('portfolio')?->id;

        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', 'alpha_dash', Rule::unique('portfolios', 'slug')->ignore($id)],
            'client' => ['nullable', 'string', 'max:150'],
            'role' => ['nullable', 'string', 'max:150'],
            'category' => ['required', Rule::in(Portfolio::CATEGORIES)],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:20000'],
            'published_at' => ['required', 'date'],
            'color' => ['required', Rule::in(Portfolio::COLORS)],
            'variant' => ['required', Rule::in(Portfolio::VARIANTS)],
            'is_featured' => ['boolean'],

            // Minimal satu teknologi: pilih yang ada ATAU ketik teknologi baru.
            'technologies' => ['nullable', 'array', 'required_without:new_technologies'],
            'technologies.*' => ['integer', 'exists:technologies,id'],
            'new_technologies' => ['nullable', 'string', 'max:300'],

            'image' => ['nullable', ...self::IMAGE_RULES],
            'remove_image' => ['boolean'],
            'gallery' => ['nullable', 'array', 'max:10'],
            'gallery.*' => self::IMAGE_RULES,
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'category' => 'kategori',
            'summary' => 'ringkasan',
            'description' => 'deskripsi',
            'published_at' => 'tanggal publikasi',
            'technologies' => 'teknologi',
            'new_technologies' => 'teknologi baru',
            'image' => 'gambar cover',
            'gallery.*' => 'gambar galeri',
        ];
    }

    public function messages(): array
    {
        return [
            'technologies.required_without' => 'Pilih minimal satu teknologi atau tulis teknologi baru.',
            'image.max' => 'Ukuran gambar cover maksimal 5MB.',
            'gallery.*.max' => 'Ukuran tiap gambar galeri maksimal 5MB.',
        ];
    }
}
