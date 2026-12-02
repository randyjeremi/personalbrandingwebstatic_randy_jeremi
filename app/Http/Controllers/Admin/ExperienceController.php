<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pengalaman kerja yang tampil di halaman Tentang.
 */
class ExperienceController extends Controller
{
    use HandlesBulkDelete;

    private function filtered(Request $request): Builder
    {
        return Experience::query()
            ->when($request->input('q'), fn ($q, $k) => $q->where(fn ($q) => $q->where('title', 'like', "%{$k}%")->orWhere('organization', 'like', "%{$k}%")));
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, Experience::class, $this->filtered($request),
            fn (Experience $experience) => (bool) $experience->delete(), 'pengalaman', 'admin.experiences.index');
    }

    public function index(Request $request): View
    {
        $experiences = $this->filtered($request)
            ->orderBy('sort_order')->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.experiences.index', ['experiences' => $experiences]);
    }

    public function create(): View
    {
        return view('admin.experiences.form', ['experience' => new Experience([
            'color' => 'blue',
            'sort_order' => (int) Experience::query()->max('sort_order') + 1,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $experience = Experience::query()->create($this->validated($request));

        return redirect()->route('admin.experiences.index')->with('success', "Pengalaman \"{$experience->title}\" berhasil ditambahkan.");
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.form', ['experience' => $experience]);
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $experience->update($this->validated($request));

        return redirect()->route('admin.experiences.index')->with('success', "Pengalaman \"{$experience->title}\" berhasil diperbarui.");
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()->route('admin.experiences.index')->with('success', "Pengalaman \"{$experience->title}\" berhasil dihapus.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'organization' => ['required', 'string', 'max:150'],
            'type' => ['nullable', 'string', 'max:100'],
            'period' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:3000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'color' => ['required', Rule::in(Portfolio::COLORS)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [], [
            'title' => 'jabatan', 'organization' => 'perusahaan/organisasi', 'period' => 'periode', 'sort_order' => 'urutan',
        ]);

        // "Figma, Branding, UI" → ['Figma', 'Branding', 'UI']
        $data['tags'] = collect(explode(',', (string) ($data['tags'] ?? '')))->map(fn ($t) => trim($t))->filter()->values()->all();

        return $data;
    }
}
