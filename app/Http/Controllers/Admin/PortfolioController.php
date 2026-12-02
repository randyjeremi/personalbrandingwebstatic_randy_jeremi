<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioRequest;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD portofolio di halaman pengelolaan (/admin/portfolios).
 */
class PortfolioController extends Controller
{
    use HandlesBulkDelete, ManagesUploads;

    public function index(Request $request): View
    {
        $portfolios = $this->filtered($request)
            ->with('technologies')
            ->sorted($request->query('sort'))
            ->paginate(10)
            ->withQueryString();

        return view('admin.portfolios.index', ['portfolios' => $portfolios]);
    }

    /** Query daftar sesuai pencarian & filter (dipakai index dan hapus massal). */
    private function filtered(Request $request): Builder
    {
        return Portfolio::query()
            ->search($request->input('q'))
            ->inCategory($request->input('category'));
    }

    public function create(): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => new Portfolio(['published_at' => now(), 'color' => 'yellow', 'variant' => 'rings', 'category' => 'branding']),
            'technologies' => Technology::query()->orderBy('name')->get(),
        ]);
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $portfolio = DB::transaction(function () use ($request) {
            $portfolio = new Portfolio($this->fields($request));
            $portfolio->slug = $this->uniqueSlug(Portfolio::class, $request->input('slug') ?: $request->input('title'));
            $portfolio->image = $this->replaceUpload($request->file('image'), 'portfolios');
            $portfolio->save();

            $this->syncTechnologies($portfolio, $request);
            $this->addGallery($portfolio, $request);

            return $portfolio;
        });

        return redirect()->route('admin.portfolios.index')
            ->with('success', "Portofolio \"{$portfolio->title}\" berhasil ditambahkan.");
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => $portfolio->load('technologies', 'images'),
            'technologies' => Technology::query()->orderBy('name')->get(),
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        DB::transaction(function () use ($request, $portfolio) {
            $portfolio->fill($this->fields($request));
            $portfolio->slug = $this->uniqueSlug(Portfolio::class, $request->input('slug') ?: $request->input('title'), $portfolio->id);

            // Gambar: ganti jika ada file baru, hapus jika dicentang, selain itu gambar lama tetap dipakai.
            if ($request->hasFile('image')) {
                $portfolio->image = $this->replaceUpload($request->file('image'), 'portfolios', $portfolio->image);
            } elseif ($request->boolean('remove_image')) {
                $this->deleteUpload($portfolio->image);
                $portfolio->image = null;
            }

            $portfolio->save();

            // Hapus gambar galeri yang dicentang (file + baris database).
            $portfolio->images()->whereIn('id', $request->input('remove_gallery', []))->get()
                ->each(function ($image) {
                    $this->deleteUpload($image->path);
                    $image->delete();
                });

            $this->syncTechnologies($portfolio, $request);
            $this->addGallery($portfolio, $request);
        });

        return redirect()->route('admin.portfolios.index')
            ->with('success', "Portofolio \"{$portfolio->title}\" berhasil diperbarui.");
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->deleteOne($portfolio);

        return redirect()->route('admin.portfolios.index')
            ->with('success', "Portofolio \"{$portfolio->title}\" berhasil dihapus.");
    }

    /** Hapus semua portofolio yang dicentang (atau semua hasil pencarian). */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, Portfolio::class, $this->filtered($request),
            fn (Portfolio $portfolio) => $this->deleteOne($portfolio), 'portofolio', 'admin.portfolios.index');
    }

    private function deleteOne(Portfolio $portfolio): bool
    {
        // Hapus semua file terkait agar tidak meninggalkan file yang tidak terpakai.
        $this->deleteUpload($portfolio->image);
        $portfolio->images->each(fn ($image) => $this->deleteUpload($image->path));
        Storage::disk('public')->deleteDirectory("portfolios/{$portfolio->id}");   // folder galeri

        return (bool) $portfolio->delete();   // baris pivot & galeri ikut terhapus (cascadeOnDelete)
    }

    /** Kolom biasa dari form. */
    private function fields(PortfolioRequest $request): array
    {
        return $request->safe()->only(['title', 'client', 'role', 'category', 'summary', 'description', 'published_at', 'color', 'variant'])
            + ['is_featured' => $request->boolean('is_featured')];
    }

    /** Simpan relasi many-to-many: teknologi yang dicentang + teknologi baru yang diketik. */
    private function syncTechnologies(Portfolio $portfolio, PortfolioRequest $request): void
    {
        $ids = collect($request->input('technologies', []))->map(fn ($id) => (int) $id);

        $newNames = collect(explode(',', (string) $request->input('new_technologies')))
            ->map(fn ($name) => trim($name))
            ->filter();

        foreach ($newNames as $name) {
            $ids->push(Technology::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id);
        }

        $portfolio->technologies()->sync($ids->unique()->all());
    }

    /** Tambah gambar galeri baru (one-to-many). */
    private function addGallery(Portfolio $portfolio, PortfolioRequest $request): void
    {
        $order = (int) $portfolio->images()->max('sort_order');

        foreach ($request->file('gallery', []) as $file) {
            $portfolio->images()->create([
                'path' => $file->store("portfolios/{$portfolio->id}", 'public'),
                'sort_order' => ++$order,
            ]);
        }
    }
}
