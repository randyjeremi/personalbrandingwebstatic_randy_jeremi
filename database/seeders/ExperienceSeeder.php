<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    /** Pengalaman kerja (teks di lang/id/about.php). */
    private const ITEMS = [
        ['key' => 'alva', 'color' => 'blue', 'tags' => ['Adobe Photoshop', 'Adobe Illustrator', 'Artificial Intelligence', 'Digital Marketing']],
        ['key' => 'ideafest', 'color' => 'orange', 'tags' => ['Project Management', 'Problem Solving', 'Technical Support', 'Teamwork']],
        ['key' => 'delitopia', 'color' => 'yellow', 'tags' => ['Image Design', 'User Experience', 'Online Graphics', 'Logo Design']],
        ['key' => 'yelo', 'color' => 'red', 'tags' => ['Landing Pages', 'Branding', 'Creative Development']],
    ];

    public function run(): void
    {
        foreach (self::ITEMS as $i => $item) {
            $text = __("about.experiences.{$item['key']}");

            Experience::query()->create([
                'title' => $text['title'],
                'organization' => $text['org'],
                'type' => $text['type'],
                'period' => $text['period'],
                'description' => isset($text['points']) ? implode("\n", $text['points']) : ($text['desc'] ?? null),
                'tags' => $item['tags'],
                'color' => $item['color'],
                'sort_order' => $i + 1,
            ]);
        }
    }
}
