<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Hapus konten dummy (buatan Factory) dari database yang sudah terisi seeder lama.
| Hanya menghapus data yang dibuat saat seeding dan bukan konten asli; data yang
| ditambahkan sendiri lewat admin setelahnya tidak disentuh. Komentar di artikel
| dummy dipindahkan ke artikel asli, jadi tidak ada komentar yang hilang.
|   php artisan content:remove-dummy
*/
Artisan::command('content:remove-dummy', function () {
    // Semua data seeder dibuat dalam beberapa detik; batasnya = waktu akun admin dibuat + 10 menit.
    $seededUntil = \App\Models\User::query()->min('created_at');
    if (! $seededUntil) {
        return $this->error('Database belum di-seed.');
    }
    $seededUntil = \Illuminate\Support\Carbon::parse($seededUntil)->addMinutes(10);

    $realSlugs = fn (array $rows) => array_column($rows, 'slug');
    $dummy = fn (string $model, string $column, array $keep) => $model::query()
        ->whereNotIn($column, $keep)
        ->where('created_at', '<=', $seededUntil);

    $portfolios = $dummy(\App\Models\Portfolio::class, 'slug', $realSlugs(\Database\Seeders\PortfolioSeeder::PROJECTS))->get();
    $blogs = $dummy(\App\Models\Blog::class, 'slug', $realSlugs(\Database\Seeders\BlogSeeder::POSTS))->get();
    $technologies = $dummy(\App\Models\Technology::class, 'name', \Database\Seeders\TechnologySeeder::NAMES)->get();

    $realBlogIds = \App\Models\Blog::query()->whereNotIn('id', $blogs->pluck('id'))->orderBy('id')->pluck('id');
    $comments = \App\Models\BlogComment::query()->whereIn('blog_id', $blogs->pluck('id'))->get();

    if ($comments->isNotEmpty() && $realBlogIds->isEmpty()) {
        return $this->error('Tidak ada artikel asli untuk menampung komentar.');
    }

    \Illuminate\Support\Facades\DB::transaction(function () use ($portfolios, $blogs, $technologies, $comments, $realBlogIds) {
        // Komentar dibagi rata ke artikel asli.
        $comments->values()->each(fn ($comment, $i) => $comment->update(['blog_id' => $realBlogIds[$i % $realBlogIds->count()]]));

        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        foreach ($portfolios as $portfolio) {
            collect([$portfolio->image])->merge($portfolio->images->pluck('path'))->filter()->each(fn ($path) => $disk->delete($path));
            $disk->deleteDirectory("portfolios/{$portfolio->id}");
            $portfolio->delete();
        }
        foreach ($blogs as $blog) {
            if ($blog->cover_image) {
                $disk->delete($blog->cover_image);
            }
            $blog->delete();
        }
        $technologies->each->delete();
    });

    $this->info("Dihapus: {$portfolios->count()} portofolio, {$blogs->count()} artikel, {$technologies->count()} teknologi dummy.");
    $this->info("{$comments->count()} komentar dipindahkan ke artikel asli.");
})->purpose('Hapus portofolio, artikel, dan teknologi dummy (komentar dipindahkan)');
