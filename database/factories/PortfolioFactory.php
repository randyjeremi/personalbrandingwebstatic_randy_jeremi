<?php

namespace Database\Factories;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Data dummy portofolio. Judul dibuat dari nama brand + jenis proyek
 * supaya fitur Search & Sort bisa diuji dengan kata kunci yang bermakna.
 *
 * @extends Factory<Portfolio>
 */
class PortfolioFactory extends Factory
{
    /** Jenis proyek per kategori. */
    private const TYPES = [
        'branding' => ['Rebranding', 'Visual Identity', 'Logo Design', 'Brand Guideline'],
        'uiux' => ['Mobile App UI', 'Dashboard UI/UX', 'Landing Page', 'Checkout Redesign'],
        'graphic' => ['Social Media Kit', 'Packaging Design', 'Poster Series', 'Menu Design'],
        'web' => ['Company Profile Website', 'E-Commerce Website', 'Event Microsite'],
        'motion' => ['Motion Teaser', 'Logo Animation', 'Explainer Video'],
    ];

    private const ROLES = ['Graphic Designer', 'UI/UX Designer', 'Brand Designer', 'Art Director', 'Motion Designer', 'Web Designer'];

    public function definition(): array
    {
        $category = fake()->randomElement(Portfolio::CATEGORIES);
        $brand = Str::title(fake()->unique()->word()).' '.fake()->randomElement(['Coffee', 'Studio', 'Bakery', 'Tech', 'Clinic', 'Travel', 'Fitness', 'Fashion', 'Academy', 'Market']);
        $title = $brand.' '.fake()->randomElement(self::TYPES[$category]);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'client' => $brand,
            'role' => fake()->randomElement(self::ROLES),
            'category' => $category,
            'summary' => fake()->sentence(14),
            'description' => implode("\n\n", fake()->paragraphs(fake()->numberBetween(2, 4))),
            'image' => null,   // gambar tidak wajib di data dummy; poster ilustrasi tampil otomatis
            'color' => fake()->randomElement(Portfolio::COLORS),
            'variant' => fake()->randomElement(Portfolio::VARIANTS),
            'is_featured' => false,
            'published_at' => fake()->dateTimeBetween('-4 years', 'now')->format('Y-m-d'),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
