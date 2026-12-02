<?php

namespace App\Models;

use App\Models\Concerns\HasSortOptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Lang;

class Portfolio extends Model
{
    use HasFactory, HasSortOptions;

    public const CATEGORIES = ['branding', 'uiux', 'graphic', 'web', 'motion'];

    public const COLORS = ['yellow', 'orange', 'red', 'green', 'blue', 'pink'];

    public const VARIANTS = ['rings', 'bars', 'arrow', 'lines', 'dots'];

    protected string $sortDateColumn = 'published_at';

    protected $fillable = [
        'title', 'slug', 'client', 'role', 'category', 'summary', 'description',
        'image', 'color', 'variant', 'is_featured', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'date',
        ];
    }

    /* ---------- Relationship ---------- */

    /** Many-to-many lewat tabel pivot portfolio_technologies. */
    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class, 'portfolio_technologies')
            ->withTimestamps()
            ->orderBy('name');
    }

    /** One-to-many: gambar galeri tambahan. */
    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /* ---------- Query scope ---------- */

    /** Cari berdasarkan judul, ringkasan/deskripsi, klien, atau nama teknologi. */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $like = "%{$keyword}%";
            $q->where('title', 'like', $like)
                ->orWhere('summary', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhere('client', 'like', $like)
                ->orWhereHas('technologies', fn (Builder $t) => $t->where('name', 'like', $like));
        });
    }

    public function scopeInCategory(Builder $query, ?string $category): Builder
    {
        return in_array($category, self::CATEGORIES, true) ? $query->where('category', $category) : $query;
    }

    /* ---------- Data turunan untuk tampilan ---------- */

    /** Label kategori sesuai bahasa aktif (lang/{bahasa}/portfolio.php). */
    public function getCategoryLabelAttribute(): string
    {
        return self::categoryLabel($this->category);
    }

    public static function categoryLabel(string $category): string
    {
        $key = "portfolio.categories.{$category}";

        return Lang::has($key) ? __($key) : ucfirst($category);
    }

    /** Path cover yang siap dipakai asset(), atau null jika belum ada gambar. */
    public function getImagePathAttribute(): ?string
    {
        return $this->image ? 'storage/'.$this->image : null;
    }

    /** Semua gambar untuk carousel: cover dulu, lalu galeri. */
    public function getGalleryAttribute(): array
    {
        return collect([$this->image])
            ->merge($this->images->pluck('path'))
            ->filter()
            ->map(fn (string $path) => 'storage/'.$path)
            ->values()
            ->all();
    }

    /** Deskripsi dipecah per paragraf (dipisah baris kosong / enter). */
    public function getParagraphsAttribute(): array
    {
        return collect(preg_split('/\R+/', (string) $this->description))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->values()
            ->all();
    }

    public function getYearAttribute(): string
    {
        return $this->published_at?->format('Y') ?? '';
    }
}
