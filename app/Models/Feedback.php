<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    public const STATUS_UNREAD = 'unread';

    public const STATUS_READ = 'read';

    public const STATUS_RESOLVED = 'resolved';

    /**
     * Supported feedback categories mapped to Indonesian display labels.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'umum' => 'Umum',
        'tampilan' => 'Tampilan & Navigasi',
        'koleksi' => 'Koleksi & Konten',
        'fitur' => 'Fitur & Performa',
        'lainnya' => 'Lainnya',
    ];

    /**
     * Supported feedback statuses mapped to Indonesian display labels.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_UNREAD => 'Belum Dibaca',
        self::STATUS_READ => 'Sudah Dibaca',
        self::STATUS_RESOLVED => 'Ditindaklanjuti',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'feedback';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'category',
        'rating',
        'message',
        'status',
        'admin_note',
        'ip_address',
        'user_agent',
        'reviewed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Scope a query to search feedback by sender name, email, or message.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $trimmed = trim($term);

        return $query->where(function (Builder $q) use ($trimmed) {
            $q->where('name', 'like', "%{$trimmed}%")
                ->orWhere('email', 'like', "%{$trimmed}%")
                ->orWhere('message', 'like', "%{$trimmed}%");
        });
    }

    /**
     * Scope a query to filter feedback by status.
     */
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (empty($status) || $status === 'all') {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter feedback by category.
     */
    public function scopeFilterCategory(Builder $query, ?string $category): Builder
    {
        if (empty($category) || $category === 'all') {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Scope a query to filter feedback by star rating.
     */
    public function scopeFilterRating(Builder $query, ?string $rating): Builder
    {
        if (empty($rating) || $rating === 'all') {
            return $query;
        }

        return $query->where('rating', (int) $rating);
    }

    /**
     * Get the human-readable category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    /**
     * Get the human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get Tailwind CSS classes for the status badge.
     */
    public function getStatusBadgeClassesAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_UNREAD => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_READ => 'bg-blue-50 text-blue-700 border-blue-200',
            self::STATUS_RESOLVED => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }
}
