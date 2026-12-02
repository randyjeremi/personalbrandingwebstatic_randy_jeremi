<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['name' => 'LinkedIn', 'handle' => 'in/randy-jeremi', 'url' => 'https://www.linkedin.com/in/randy-jeremi-260296287/', 'letter' => 'in', 'color' => 'blue'],
            ['name' => 'Behance', 'handle' => 'randyjeremy', 'url' => 'https://www.behance.net/randyjeremy', 'letter' => 'Be', 'color' => 'orange'],
            ['name' => 'Instagram', 'handle' => '@randy_jrmy', 'url' => 'https://www.instagram.com/randy_jrmy/', 'letter' => 'IG', 'color' => 'pink'],
            ['name' => 'Pinterest', 'handle' => '@randy_jrmy', 'url' => 'https://id.pinterest.com/randy_jrmy/_created/', 'letter' => 'P', 'color' => 'red'],
            ['name' => 'GitHub', 'handle' => '@randyjeremi', 'url' => 'https://github.com/randyjeremi?tab=repositories', 'letter' => 'G', 'color' => 'ink'],
        ];

        foreach ($links as $i => $link) {
            SocialLink::query()->create($link + ['sort_order' => $i + 1]);
        }
    }
}
