<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TechnologySeeder extends Seeder
{
    /** Teknologi & tools yang benar-benar dipakai + beberapa tambahan untuk variasi data. */
    public const NAMES = [
        'Adobe Illustrator', 'Adobe Photoshop', 'After Effects', 'Figma', 'Logo Design', 'Brand Identity',
        'Illustration', 'UI Design', 'UX Design', 'Landing Page', 'Social Media Design', 'Product Visual',
        'Mobile App', 'Laravel', 'Tailwind CSS', 'Blender', 'Generative AI', 'Typography',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $name) {
            Technology::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        // Tambahan acak dari Factory.
        Technology::factory()->count(4)->create();
    }
}
