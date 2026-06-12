<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'image',
        'content',
        'author',
        'meta_title',
        'meta_description',
        'views',
        'is_featured',
        'published_at',
    ];

    /**
     * Cast tipe data otomatis.
     */
    protected $casts = [
        'published_at' => 'datetime',
        'is_featured'  => 'boolean',
        'views'        => 'integer',
    ];

    // ----------------------------------------------------------------
    // Boot — auto-generate slug & published_at saat creating
    // ----------------------------------------------------------------

    protected static function booted(): void
    {
        static::creating(function (Article $article): void {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }

            if (empty($article->published_at)) {
                $article->published_at = now();
            }
        });

        static::updating(function (Article $article): void {
            if ($article->isDirty('title') && ! $article->isDirty('slug')) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    // ----------------------------------------------------------------
    // Route model binding — pakai slug bukan id
    // ----------------------------------------------------------------

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ----------------------------------------------------------------
    // Relationships
    // ----------------------------------------------------------------

    /**
     * Artikel milik satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ----------------------------------------------------------------
    // Query Scopes
    // ----------------------------------------------------------------

    /**
     * Hanya artikel yang sudah dipublish (published_at <= sekarang).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /**
     * Hanya artikel yang ditandai featured.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Filter berdasarkan kategori (by slug).
     */
    public function scopeInCategory(Builder $query, string $categorySlug): Builder
    {
        return $query->whereHas(
            'category',
            fn (Builder $q) => $q->where('slug', $categorySlug)
        );
    }

    /**
     * Pencarian fulltext pada title, content, dan author.
     */
    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        return $query->where(function (Builder $q) use ($keyword): void {
            $q->where('title',   'like', "%{$keyword}%")
              ->orWhere('content', 'like', "%{$keyword}%")
              ->orWhere('author',  'like', "%{$keyword}%");
        });
    }

    // ----------------------------------------------------------------
    // Accessors (Laravel 9+ syntax)
    // ----------------------------------------------------------------

    /**
     * URL gambar — fallback ke placeholder jika tidak ada.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('storage/' . $this->image))) {
            return asset('storage/' . $this->image);
        }

        return asset('images/default-article.svg');
    }

    /**
     * Teks pendek tanpa tag HTML (excerpt ~160 karakter).
     */
    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags($this->content), 160);
    }

    // ----------------------------------------------------------------
    // Methods
    // ----------------------------------------------------------------

    /**
     * Tambah view count sebesar 1.
     */
    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
