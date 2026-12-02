<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = ['title', 'organization', 'type', 'period', 'description', 'tags', 'color', 'sort_order'];

    protected function casts(): array
    {
        return ['tags' => 'array'];
    }

    /** Deskripsi: satu baris = satu poin. */
    public function getPointsAttribute(): array
    {
        return collect(preg_split('/\R+/', (string) $this->description))
            ->map(fn ($line) => trim(ltrim(trim($line), '-•')))
            ->filter()
            ->values()
            ->all();
    }

    /** Bentuk array yang dipakai komponen <x-timeline-item>. */
    public function toTimelineItem(): array
    {
        $points = $this->points;

        return [
            'title' => $this->title,
            'org' => $this->organization,
            'type' => $this->type,
            'period' => $this->period,
            'color' => $this->color,
            'desc' => count($points) === 1 ? $points[0] : null,
            'points' => count($points) > 1 ? $points : [],
            'tags' => $this->tags ?? [],
        ];
    }
}
