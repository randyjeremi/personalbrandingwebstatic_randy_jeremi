<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /** slug => [nama, warna]. Slug sama dengan kategori blog di versi statis. */
    public const CATEGORIES = [
        'design' => ['Desain', 'yellow'],
        'experience' => ['Pengalaman', 'orange'],
        'ai' => ['AI', 'blue'],
        'learning' => ['Belajar', 'green'],
        'tutorial' => ['Tutorial', 'red'],
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $slug => [$name, $color]) {
            Category::query()->create(['slug' => $slug, 'name' => $name, 'color' => $color]);
        }
    }
}
