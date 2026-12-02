<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Pilihan pengurutan yang sama untuk Portofolio & Blog.
 * Model yang memakai trait ini menentukan kolom tanggalnya lewat $sortDateColumn.
 */
trait HasSortOptions
{
    /** Nilai yang boleh dipakai di query string ?sort=... */
    public const SORTS = ['newest', 'oldest', 'title_asc', 'title_desc'];

    /**
     * Contoh: Portfolio::query()->sorted('title_asc')
     */
    public function scopeSorted(Builder $query, ?string $sort): Builder
    {
        $date = $this->sortDateColumn ?? 'created_at';

        return match ($sort) {
            'oldest' => $query->orderBy($date)->orderBy('id'),
            'title_asc' => $query->orderBy('title'),
            'title_desc' => $query->orderByDesc('title'),
            default => $query->orderByDesc($date)->orderByDesc('id'),   // newest
        };
    }
}
