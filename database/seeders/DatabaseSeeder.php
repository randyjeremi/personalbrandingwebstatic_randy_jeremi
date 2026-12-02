<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // Konten awal diambil dari teks Bahasa Indonesia di folder lang/id.
        App::setLocale('id');

        // Database baru = file upload lama tidak terpakai lagi, jadi folder upload dibersihkan.
        foreach (['portfolios', 'blogs', 'settings'] as $folder) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        $this->call([
            UserSeeder::class,
            TechnologySeeder::class,
            CategorySeeder::class,
            PortfolioSeeder::class,
            BlogSeeder::class,
            ExperienceSeeder::class,
            SocialLinkSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
