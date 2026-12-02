<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use HandlesBulkDelete, ManagesUploads;

    private function filtered(Request $request): Builder
    {
        return Category::query()->when($request->input('q'), fn ($q, $keyword) => $q->where('name', 'like', "%{$keyword}%"));
    }

    public function index(Request $request): View
    {
        $categories = $this->filtered($request)
            ->withCount('blogs')
            ->orderBy($request->query('sort') === 'blogs' ? 'blogs_count' : 'name', $request->query('sort') === 'blogs' ? 'desc' : 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['color' => 'yellow'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug(Category::class, $data['name']);
        Category::query()->create($data);

        return redirect()->route('admin.categories.index')->with('success', "Kategori \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        $data['slug'] = $this->uniqueSlug(Category::class, $data['name'], $category->id);
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Kategori yang masih dipakai artikel tidak boleh dihapus (foreign key restrict).
        if ($category->blogs()->exists()) {
            return back()->with('error', "Kategori \"{$category->name}\" masih dipakai {$category->blogs()->count()} artikel. Pindahkan atau hapus artikelnya dulu.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Kategori \"{$category->name}\" berhasil dihapus.");
    }

    /** Hapus massal; kategori yang masih dipakai artikel dilewati. */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, Category::class, $this->filtered($request), function (Category $category) {
            if ($category->blogs()->exists()) {
                return "\"{$category->name}\" masih dipakai artikel";
            }

            return (bool) $category->delete();
        }, 'kategori', 'admin.categories.index');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category?->id)],
            'color' => ['required', Rule::in(Portfolio::COLORS)],
        ], [], ['name' => 'nama kategori', 'color' => 'warna']);
    }
}
