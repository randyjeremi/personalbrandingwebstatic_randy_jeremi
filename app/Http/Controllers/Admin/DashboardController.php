<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use App\Models\Experience;
use App\Models\Portfolio;
use App\Models\SocialLink;
use App\Models\Technology;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = [
            ['label' => 'Portofolio', 'value' => Portfolio::query()->count(), 'route' => 'admin.portfolios.index', 'color' => 'red'],
            ['label' => 'Artikel blog', 'value' => Blog::query()->count(), 'route' => 'admin.blogs.index', 'color' => 'green'],
            ['label' => 'Komentar', 'value' => BlogComment::query()->count(), 'route' => 'admin.comments.index', 'color' => 'orange'],
            ['label' => 'Kategori', 'value' => Category::query()->count(), 'route' => 'admin.categories.index', 'color' => 'yellow'],
            ['label' => 'Teknologi', 'value' => Technology::query()->count(), 'route' => 'admin.technologies.index', 'color' => 'blue'],
            ['label' => 'Pengalaman', 'value' => Experience::query()->count(), 'route' => 'admin.experiences.index', 'color' => 'pink'],
            ['label' => 'Media sosial', 'value' => SocialLink::query()->count(), 'route' => 'admin.social-links.index', 'color' => 'ink'],
        ];

        return view('admin.dashboard', [
            'counts' => $counts,
            'latestPortfolios' => Portfolio::query()->sorted('newest')->take(5)->get(),
            'latestComments' => BlogComment::query()->with('blog:id,title,slug')->latest()->take(5)->get(),
        ]);
    }
}
