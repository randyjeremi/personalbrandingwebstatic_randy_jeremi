<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Data dummy artikel blog. Isi ditulis dalam Markdown sederhana
 * (paragraf, subjudul "## ", daftar "- ", kutipan "> ").
 *
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    private const TEMPLATES = [
        ':n Tips :topic untuk Pemula',
        'Belajar :topic dari Nol',
        'Kesalahan Umum dalam :topic',
        'Studi Kasus: :topic untuk UMKM',
        'Workflow :topic yang Lebih Cepat',
        'Tren :topic Tahun Ini',
        'Catatan Proyek: :topic',
    ];

    private const TOPICS = [
        'Desain Logo', 'Tipografi', 'Color Palette', 'UI Mobile', 'Landing Page', 'Figma',
        'Motion Graphics', 'After Effects', 'Prompt AI', 'Branding', 'Portofolio Desain', 'Grid Layout',
    ];

    public function definition(): array
    {
        $title = Str::of(fake()->randomElement(self::TEMPLATES))
            ->replace(':n', (string) fake()->numberBetween(3, 9))
            ->replace(':topic', fake()->randomElement(self::TOPICS))
            ->toString();

        $content = implode("\n\n", [
            fake()->paragraph(5),
            '## '.Str::title(fake()->words(3, true)),
            fake()->paragraph(6),
            '- '.implode("\n- ", fake()->sentences(3)),
            '> '.fake()->sentence(12),
            fake()->paragraph(4),
        ]);

        return [
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'excerpt' => fake()->sentence(18),
            'content' => $content,
            'cover_image' => null,
            'variant' => fake()->randomElement(['rings', 'bars', 'arrow', 'lines', 'dots']),
            'read_time' => Blog::estimateReadTime($content),
            'published_at' => fake()->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
