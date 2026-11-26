<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class BeritaCategory extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'berita_categories';

    /**
     * Allowed Tailwind color keys for category badges.
     *
     * @var array<string, string>
     */
    public const BADGE_COLORS = [
        'blue' => 'Biru BPS',
        'emerald' => 'Hijau Zamrud',
        'amber' => 'Kuning Emas',
        'indigo' => 'Biru Indigo',
        'rose' => 'Merah Mawar',
        'slate' => 'Abu Netral',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'badge_color',
    ];

    /**
     * Boot model events to ensure slug is always populated and unique.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (BeritaCategory $category) {
            $source = ! empty($category->slug) ? $category->slug : $category->name;
            $category->slug = static::generateUniqueSlug($source, $category->exists ? $category->id : null);
        });
    }

    /**
     * Generate a unique slug for the category.
     */
    public static function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'kategori-berita';
        $candidate = $base;
        $suffix = 2;

        while (
            static::query()
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $candidate)
                ->exists()
        ) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Get the news articles in this category.
     */
    public function beritas(): HasMany
    {
        return $this->hasMany(Berita::class, 'berita_category_id');
    }

    /**
     * Scope a query to search categories by name, slug, or description.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $term = trim($term);

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('slug', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * Return Tailwind utility classes for this category's badge color.
     */
    public function getBadgeClassesAttribute(): string
    {
        return match ($this->badge_color) {
            'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'amber' => 'bg-amber-50 text-amber-800 border-amber-200',
            'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
            'slate' => 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-blue-50 text-blue-700 border-blue-200',
        };
    }
}
