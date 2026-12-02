<?php

namespace App\Models;

use App\Models\Concerns\HasSortOptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory, HasSortOptions;

    protected string $sortDateColumn = 'published_at';

    protected $fillable = [
        'category_id', 'title', 'slug', 'excerpt', 'content',
        'cover_image', 'variant', 'read_time', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'read_time' => 'integer',
        ];
    }

    /* ---------- Relationship ---------- */

    /** Many-to-one: artikel milik satu kategori. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** One-to-many: komentar pembaca, terbaru di atas. */
    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class)->latest();
    }

    /* ---------- Query scope ---------- */

    /** Cari berdasarkan judul, isi, ringkasan, atau nama kategori. */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $like = "%{$keyword}%";
            $q->where('title', 'like', $like)
                ->orWhere('excerpt', 'like', $like)
                ->orWhere('content', 'like', $like)
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', $like));
        });
    }

    public function scopeInCategory(Builder $query, ?string $slug): Builder
    {
        return $slug ? $query->whereHas('category', fn (Builder $c) => $c->where('slug', $slug)) : $query;
    }

    /** Hanya artikel yang tanggal publikasinya sudah lewat (untuk halaman publik). */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published_at', '<=', now());
    }

    /* ---------- Data turunan untuk tampilan ---------- */

    public function getCoverPathAttribute(): ?string
    {
        return $this->cover_image ? 'storage/'.$this->cover_image : null;
    }

    /** Warna aksen mengikuti warna kategori. */
    public function getColorAttribute(): string
    {
        return $this->category?->color ?? 'yellow';
    }

    /** Isi artikel (Markdown) diubah ke HTML. HTML mentah dari input dibuang demi keamanan. */
    public function getContentHtmlAttribute(): string
    {
        return Str::markdown((string) $this->content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /** Estimasi waktu baca ±200 kata per menit. */
    public static function estimateReadTime(string $content): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($content)) / 200));
    }
}
