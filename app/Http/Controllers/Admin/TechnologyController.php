<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TechnologyController extends Controller
{
    use HandlesBulkDelete, ManagesUploads;

    private function filtered(Request $request): Builder
    {
        return Technology::query()->when($request->input('q'), fn ($q, $keyword) => $q->where('name', 'like', "%{$keyword}%"));
    }

    public function index(Request $request): View
    {
        $technologies = $this->filtered($request)
            ->withCount('portfolios')
            ->orderBy($request->query('sort') === 'used' ? 'portfolios_count' : 'name', $request->query('sort') === 'used' ? 'desc' : 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.technologies.index', ['technologies' => $technologies]);
    }

    public function create(): View
    {
        return view('admin.technologies.form', ['technology' => new Technology()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug(Technology::class, $data['name']);
        Technology::query()->create($data);

        return redirect()->route('admin.technologies.index')->with('success', "Teknologi \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function edit(Technology $technology): View
    {
        return view('admin.technologies.form', ['technology' => $technology]);
    }

    public function update(Request $request, Technology $technology): RedirectResponse
    {
        $data = $this->validated($request, $technology);
        $data['slug'] = $this->uniqueSlug(Technology::class, $data['name'], $technology->id);
        $technology->update($data);

        return redirect()->route('admin.technologies.index')->with('success', "Teknologi \"{$technology->name}\" berhasil diperbarui.");
    }

    public function destroy(Technology $technology): RedirectResponse
    {
        $technology->delete();   // relasi di tabel pivot ikut terhapus

        return redirect()->route('admin.technologies.index')->with('success', "Teknologi \"{$technology->name}\" berhasil dihapus.");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, Technology::class, $this->filtered($request),
            fn (Technology $technology) => (bool) $technology->delete(), 'teknologi', 'admin.technologies.index');
    }

    private function validated(Request $request, ?Technology $technology = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('technologies', 'name')->ignore($technology?->id)],
        ], [], ['name' => 'nama teknologi']);
    }
}
