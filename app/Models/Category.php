<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'categories';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
    ];

    /**
     * Boot function to automatically generate unique slug.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Category $category) {
            $source = ! empty($category->slug) ? $category->slug : $category->name;
            $base = Str::slug($source) ?: 'kategori';
            $candidate = $base;
            $suffix = 2;

            while (
                static::query()
                    ->when($category->exists, fn ($q) => $q->where('id', '!=', $category->id))
                    ->where('slug', $candidate)
                    ->exists()
            ) {
                $candidate = $base.'-'.$suffix;
                $suffix++;
            }

            $category->slug = $candidate;
        });
    }

    /**
     * Get the books for this category.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
