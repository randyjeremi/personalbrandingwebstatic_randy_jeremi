<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Daftar artikel + pencarian (judul, isi, kategori), filter kategori, pengurutan, pagination.
     */
    public function index(Request $request): View
    {
        $posts = Blog::query()
            ->with('category')
            ->withCount('comments')
            ->published()
            ->search($request->query('q'))
            ->inCategory($request->query('category'))
            ->sorted($request->query('sort'))
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()->has('blogs')->orderBy('name')->pluck('name', 'slug');

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'sorts' => Blog::SORTS,
        ]);
    }

    /**
     * Detail artikel berdasarkan slug di URL, lengkap dengan komentar.
     */
    public function show(Blog $blog): View
    {
        // Artikel terjadwal (tanggal publikasi di masa depan) belum boleh dibaca publik.
        abort_if($blog->published_at->isFuture(), 404);

        $blog->load(['category', 'comments']);

        $newer = Blog::query()->published()->where('published_at', '>', $blog->published_at)->orderBy('published_at')->first();
        $older = Blog::query()->published()->where('published_at', '<', $blog->published_at)->orderByDesc('published_at')->first();

        // "Baca juga": utamakan kategori yang sama.
        $related = Blog::query()->with('category')->published()->whereKeyNot($blog->id)
            ->orderByRaw('category_id = ? desc', [$blog->category_id])
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('blog.show', ['post' => $blog, 'newer' => $newer, 'older' => $older, 'related' => $related]);
    }

    /**
     * Simpan komentar pembaca (relasi one-to-many Blog → BlogComment).
     */
    public function comment(Request $request, Blog $blog): RedirectResponse
    {
        abort_if($blog->published_at->isFuture(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
        ], [], [
            'name' => __('blog.comments.name'),
            'email' => __('blog.comments.email'),
            'body' => __('blog.comments.body'),
        ]);

        $blog->comments()->create($data);

        return redirect()->to(route('blog.show', $blog).'#comments')->with('success', __('blog.comments.success'));
    }
}
