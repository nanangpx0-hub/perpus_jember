<?php

namespace App\Models;

use App\Support\HtmlSanitizer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'beritas';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_kegiatan',
        'slug',
        'berita_category_id',
        'foto_kegiatan',
        'tanggal_kegiatan',
        'excerpt',
        'narasi',
        'status',
        'user_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'berita_category_id' => 'integer',
            'user_id' => 'integer',
        ];
    }

    /**
     * Boot model events to ensure slug and status always have valid defaults.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Berita $berita) {
            if (empty($berita->status)) {
                $berita->status = self::STATUS_PUBLISHED;
            }

            $source = ! empty($berita->slug) ? $berita->slug : $berita->nama_kegiatan;
            $berita->slug = static::generateUniqueSlug($source, $berita->exists ? $berita->id : null);
        });
    }

    /**
     * Generate a unique URL slug for a news article.
     */
    public static function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'berita';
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
     * Get the category of this news article.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BeritaCategory::class, 'berita_category_id');
    }

    /**
     * Get the admin author of this news article.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Determine whether this news article is published.
     */
    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    /**
     * Get the full URL to the activity photo with safe fallback.
     */
    public function getFotoUrlAttribute(): string
    {
        $path = $this->foto_kegiatan;

        if (! empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            $storageRelative = str_starts_with($path, 'storage/')
                ? substr($path, strlen('storage/'))
                : $path;

            if (Storage::disk('public')->exists($storageRelative)) {
                return asset('storage/'.$storageRelative);
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }

            if (file_exists(public_path('uploads/berita/'.$path))) {
                return asset('uploads/berita/'.$path);
            }
        }

        return asset('assets/images/bg-berita.webp');
    }

    /**
     * Get formatted Indonesian date (e.g. 18 Februari 2026).
     */
    public function getTanggalFormattedAttribute(): string
    {
        return $this->tanggal_kegiatan
            ? Carbon::parse($this->tanggal_kegiatan)->locale('id')->translatedFormat('d F Y')
            : '-';
    }

    /**
     * Get formatted Indonesian day and date (e.g. Rabu, 18 Februari 2026).
     */
    public function getHariTanggalAttribute(): string
    {
        return $this->tanggal_kegiatan
            ? Carbon::parse($this->tanggal_kegiatan)->locale('id')->translatedFormat('l, d F Y')
            : '-';
    }

    /**
     * Get concise excerpt of the news article.
     */
    public function getRingkasanAttribute(): string
    {
        if (! empty($this->excerpt)) {
            return trim($this->excerpt);
        }

        return Str::limit(HtmlSanitizer::toPlainText($this->narasi), 150);
    }

    /**
     * Get sanitized HTML content safe for rendering in Blade views.
     */
    public function getSafeContentAttribute(): string
    {
        return HtmlSanitizer::sanitize($this->narasi);
    }

    /**
     * Estimated reading time.
     */
    public function getEstimasiBacaAttribute(): string
    {
        $words = str_word_count(HtmlSanitizer::toPlainText($this->narasi));
        $minutes = max(1, (int) ceil($words / 150));

        return $minutes.' mnt baca';
    }

    /**
     * Scope a query to only published news articles.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Scope a query to search by title, excerpt, slug, or content.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $term = trim($term);

        return $query->where(function (Builder $q) use ($term) {
            $q->where('nama_kegiatan', 'like', "%{$term}%")
                ->orWhere('excerpt', 'like', "%{$term}%")
                ->orWhere('narasi', 'like', "%{$term}%")
                ->orWhere('slug', 'like', "%{$term}%");
        });
    }

    /**
     * Scope a query to filter by category ID or slug.
     */
    public function scopeFilterCategory(Builder $query, mixed $category): Builder
    {
        if (empty($category) || $category === 'all') {
            return $query;
        }

        if (is_numeric($category)) {
            return $query->where('berita_category_id', (int) $category);
        }

        return $query->whereHas('category', function (Builder $q) use ($category) {
            $q->where('slug', $category);
        });
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (empty($status) || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter by year.
     */
    public function scopeFilterYear(Builder $query, ?string $year): Builder
    {
        if (! empty($year) && $year !== 'all' && is_numeric($year)) {
            return $query->whereBetween('tanggal_kegiatan', [
                $year.'-01-01',
                $year.'-12-31',
            ]);
        }

        return $query;
    }

    /**
     * Scope a query to filter by month.
     */
    public function scopeFilterMonth(Builder $query, ?string $month): Builder
    {
        if (! empty($month) && $month !== 'all') {
            return $query->whereMonth('tanggal_kegiatan', $month);
        }

        return $query;
    }
}
