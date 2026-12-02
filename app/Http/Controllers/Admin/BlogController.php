<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD artikel blog di halaman pengelolaan (/admin/blogs).
 */
class BlogController extends Controller
{
    use HandlesBulkDelete, ManagesUploads;

    /** Query daftar sesuai pencarian & filter (dipakai index dan hapus massal). */
    private function filtered(Request $request): Builder
    {
        return Blog::query()
            ->search($request->input('q'))
            ->inCategory($request->input('category'));
    }

    public function index(Request $request): View
    {
        $blogs = $this->filtered($request)
            ->with('category')
            ->withCount('comments')
            ->sorted($request->query('sort'))
            ->paginate(10)
            ->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'categories' => Category::query()->orderBy('name')->pluck('name', 'slug'),
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog(['published_at' => now(), 'variant' => 'dots']),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $blog = new Blog($this->fields($request));
        // Slug otomatis dibuat dari judul (kecuali diisi manual).
        $blog->slug = $this->uniqueSlug(Blog::class, $request->input('slug') ?: $request->input('title'));
        $blog->cover_image = $this->replaceUpload($request->file('cover_image'), 'blogs');
        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', "Artikel \"{$blog->title}\" berhasil ditambahkan.");
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', [
            'blog' => $blog,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(BlogRequest $request, Blog $blog): RedirectResponse
    {
        $blog->fill($this->fields($request));
        $blog->slug = $this->uniqueSlug(Blog::class, $request->input('slug') ?: $request->input('title'), $blog->id);

        if ($request->hasFile('cover_image')) {
            $blog->cover_image = $this->replaceUpload($request->file('cover_image'), 'blogs', $blog->cover_image);
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteUpload($blog->cover_image);
            $blog->cover_image = null;
        }

        $blog->save();

        return redirect()->route('admin.blogs.index')->with('success', "Artikel \"{$blog->title}\" berhasil diperbarui.");
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $this->deleteOne($blog);

        return redirect()->route('admin.blogs.index')->with('success', "Artikel \"{$blog->title}\" berhasil dihapus.");
    }

    /** Hapus semua artikel yang dicentang (atau semua hasil pencarian). */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, Blog::class, $this->filtered($request),
            fn (Blog $blog) => $this->deleteOne($blog), 'artikel', 'admin.blogs.index');
    }

    private function deleteOne(Blog $blog): bool
    {
        $this->deleteUpload($blog->cover_image);

        return (bool) $blog->delete();   // komentar ikut terhapus (cascadeOnDelete)
    }

    private function fields(BlogRequest $request): array
    {
        $data = $request->safe()->only(['title', 'category_id', 'excerpt', 'content', 'published_at', 'variant', 'read_time']);
        // Jika waktu baca dikosongkan, hitung otomatis dari jumlah kata.
        $data['read_time'] = $data['read_time'] ?? Blog::estimateReadTime($data['content']);

        return $data;
    }
}
