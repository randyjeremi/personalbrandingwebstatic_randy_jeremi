<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Hapus banyak data sekaligus dari halaman daftar admin.
 *
 * Form mengirim:
 * - ids[]  → id data yang dicentang, atau
 * - all=1  → semua data yang cocok dengan pencarian/filter saat ini (semua halaman).
 */
trait HandlesBulkDelete
{
    /**
     * @param  class-string<Model>  $model
     * @param  Builder  $filtered  query yang sama dengan halaman daftar (sudah termasuk ?q & ?category)
     * @param  callable(Model): (true|string)  $deleteOne  hapus satu data; kembalikan true, atau alasan jika dilewati
     */
    protected function bulkDelete(Request $request, string $model, Builder $filtered, callable $deleteOne, string $label, string $indexRoute): RedirectResponse
    {
        $ids = collect($request->input('ids', []))->filter(fn ($id) => ctype_digit((string) $id))->map(fn ($id) => (int) $id);

        $items = $request->boolean('all')
            ? $filtered->get()
            : $model::query()->whereKey($ids->all())->get();

        $redirect = redirect()->route($indexRoute, array_filter($request->only(['q', 'category', 'sort'])));

        if ($items->isEmpty()) {
            return $redirect->with('error', 'Pilih minimal satu data untuk dihapus.');
        }

        $deleted = 0;
        $skipped = [];

        foreach ($items as $item) {
            $result = $deleteOne($item);
            $result === true ? $deleted++ : $skipped[] = $result;
        }

        if ($deleted > 0) {
            $redirect->with('success', "{$deleted} {$label} berhasil dihapus.");
        }

        if ($skipped) {
            $redirect->with('error', count($skipped).' data dilewati: '.implode('; ', array_slice($skipped, 0, 5)).(count($skipped) > 5 ? '; …' : ''));
        }

        return $redirect;
    }
}
