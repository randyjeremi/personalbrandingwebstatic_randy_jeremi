<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesBulkDelete;
use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kontak media sosial (tampil di Kontak, menu, dan footer).
 */
class SocialLinkController extends Controller
{
    use HandlesBulkDelete;

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDelete($request, SocialLink::class, SocialLink::query(),
            fn (SocialLink $link) => (bool) $link->delete(), 'kontak', 'admin.social-links.index');
    }

    public function index(): View
    {
        return view('admin.social-links.index', [
            'links' => SocialLink::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.social-links.form', ['link' => new SocialLink([
            'color' => 'ink',
            'sort_order' => (int) SocialLink::query()->max('sort_order') + 1,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $link = SocialLink::query()->create($this->validated($request));

        return redirect()->route('admin.social-links.index')->with('success', "Kontak \"{$link->name}\" berhasil ditambahkan.");
    }

    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-links.form', ['link' => $socialLink]);
    }

    public function update(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update($this->validated($request));

        return redirect()->route('admin.social-links.index')->with('success', "Kontak \"{$socialLink->name}\" berhasil diperbarui.");
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return redirect()->route('admin.social-links.index')->with('success', "Kontak \"{$socialLink->name}\" berhasil dihapus.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'handle' => ['nullable', 'string', 'max:100'],
            'url' => ['required', 'url:http,https', 'max:255'],
            'letter' => ['required', 'string', 'max:3'],
            'color' => ['required', Rule::in([...Portfolio::COLORS, 'ink'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ], [], ['name' => 'nama platform', 'url' => 'URL', 'letter' => 'huruf lencana', 'sort_order' => 'urutan']);
    }
}
