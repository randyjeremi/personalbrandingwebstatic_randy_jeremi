<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class PortfolioSeeder extends Seeder
{
    /**
     * Proyek asli dari website versi statis (AFL-1).
     * Teks diambil dari lang/id/portfolio.php, gambar disalin dari public/images/portfolio/{slug}
     * ke storage publik (storage/app/public/portfolios/{slug}).
     */
    private const PROJECTS = [
        ['slug' => 'ah-bang-kopitiam-logo', 'category' => 'branding', 'date' => '2025-03-10', 'color' => 'red', 'variant' => 'rings', 'featured' => true,
            'tech' => ['Adobe Illustrator', 'Logo Design', 'Brand Identity', 'Illustration']],
        ['slug' => 'linkara-branding', 'category' => 'branding', 'date' => '2024-08-15', 'color' => 'blue', 'variant' => 'dots', 'featured' => true,
            'tech' => ['Adobe Illustrator', 'Figma', 'Brand Identity', 'Logo Design']],
        ['slug' => 'astra-daihatsu-blitar-landing-page', 'category' => 'uiux', 'date' => '2024-05-20', 'color' => 'orange', 'variant' => 'bars', 'featured' => false,
            'tech' => ['Figma', 'UI Design', 'UX Design', 'Landing Page']],
        ['slug' => 'amara-professional-social-media', 'category' => 'graphic', 'date' => '2026-03-01', 'color' => 'pink', 'variant' => 'lines', 'featured' => true,
            'tech' => ['Adobe Illustrator', 'Adobe Photoshop', 'Social Media Design', 'Product Visual']],
        ['slug' => 'gms-bizcon-branding', 'category' => 'branding', 'date' => '2024-02-12', 'color' => 'yellow', 'variant' => 'arrow', 'featured' => false,
            'tech' => ['Figma', 'Adobe Illustrator', 'Brand Identity', 'Logo Design']],
        ['slug' => 'happyfresh-ui-ux-refresh', 'category' => 'uiux', 'date' => '2024-01-08', 'color' => 'green', 'variant' => 'dots', 'featured' => false,
            'tech' => ['Figma', 'UI Design', 'UX Design', 'Mobile App']],
    ];

    public function run(): void
    {
        $technologyIds = Technology::query()->pluck('id', 'name');

        foreach (self::PROJECTS as $data) {
            $text = __("portfolio.projects.{$data['slug']}");
            $images = $this->copyImages($data['slug']);

            $portfolio = Portfolio::query()->create([
                'title' => $text['title'],
                'slug' => $data['slug'],
                'client' => $text['client'],
                'role' => $text['role'],
                'category' => $data['category'],
                'summary' => $text['summary'],
                'description' => implode("\n\n", $text['description']),
                'image' => array_shift($images),   // file pertama = cover
                'color' => $data['color'],
                'variant' => $data['variant'],
                'is_featured' => $data['featured'],
                'published_at' => $data['date'],
            ]);

            foreach ($images as $i => $path) {
                $portfolio->images()->create(['path' => $path, 'sort_order' => $i]);
            }

            $portfolio->technologies()->attach($technologyIds->only($data['tech'])->values());
        }

        // Data dummy dari Factory: masing-masing memakai 1–4 teknologi acak.
        Portfolio::factory()->count(12)->create()->each(function (Portfolio $portfolio) use ($technologyIds) {
            $portfolio->technologies()->attach($technologyIds->random(fake()->numberBetween(1, 4))->values());
        });
    }

    /** Salin gambar proyek ke storage publik. Mengembalikan daftar path relatif. */
    private function copyImages(string $slug): array
    {
        $folder = public_path("images/portfolio/{$slug}");

        if (! File::isDirectory($folder)) {
            return [];
        }

        return collect(File::files($folder))
            ->sortBy(fn ($file) => $file->getFilename())
            ->map(function ($file) use ($slug) {
                $path = "portfolios/{$slug}/".$file->getFilename();
                Storage::disk('public')->put($path, File::get($file->getPathname()));

                return $path;
            })
            ->values()
            ->all();
    }
}
