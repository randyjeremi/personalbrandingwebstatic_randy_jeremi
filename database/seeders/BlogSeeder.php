<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /** Artikel asli dari versi statis (teks di lang/id/blog.php). */
    private const POSTS = [
        ['slug' => 'beautiful-mess-proses-desain', 'category' => 'design', 'date' => '2026-05-02 09:00', 'read_time' => 4, 'variant' => 'dots'],
        ['slug' => 'belakang-panggung-ideafest-sub-2026', 'category' => 'experience', 'date' => '2026-09-05 09:00', 'read_time' => 5, 'variant' => 'lines'],
        ['slug' => 'ai-di-proses-kreatif', 'category' => 'ai', 'date' => '2026-07-14 09:00', 'read_time' => 6, 'variant' => 'bars'],
        ['slug' => 'dari-smk-ke-informatika', 'category' => 'learning', 'date' => '2026-02-20 09:00', 'read_time' => 5, 'variant' => 'arrow'],
        ['slug' => 'efek-popcorn-after-effects', 'category' => 'tutorial', 'date' => '2026-04-18 09:00', 'read_time' => 4, 'variant' => 'rings'],
    ];

    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');

        foreach (self::POSTS as $data) {
            $text = __("blog.posts.{$data['slug']}");

            Blog::query()->create([
                'category_id' => $categories[$data['category']],
                'title' => $text['title'],
                'slug' => $data['slug'],
                'excerpt' => $text['excerpt'],
                'content' => self::blocksToMarkdown($text['content']),
                'variant' => $data['variant'],
                'read_time' => $data['read_time'],
                'published_at' => $data['date'],
            ]);
        }

        // 20 artikel dummy dengan kategori acak dari kategori yang sudah ada.
        Blog::factory()
            ->count(20)
            ->state(fn () => ['category_id' => $categories->random()])
            ->create();

        // Setiap artikel mendapat jumlah komentar yang berbeda-beda secara acak (0–8).
        Blog::query()->each(function (Blog $blog) {
            BlogComment::factory()->count(fake()->numberBetween(0, 8))->create(['blog_id' => $blog->id]);
        });
    }

    /** Ubah blok konten versi statis (p, h2, list, quote) menjadi Markdown. */
    public static function blocksToMarkdown(array $blocks): string
    {
        return collect($blocks)->map(fn (array $block) => match ($block['type']) {
            'h2' => '## '.$block['text'],
            'list' => collect($block['items'])->map(fn ($item) => '- '.$item)->implode("\n"),
            'quote' => '> '.$block['text'],
            default => $block['text'],
        })->implode("\n\n");
    }
}
