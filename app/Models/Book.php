<?php

namespace App\Models;

use App\Enums\BookStatus;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Deterministic cover palettes used to render generated storefront artwork.
     *
     * @var array<int, array<string, string>>
     */
    public const STOREFRONT_COVERS = [
        ['bg' => 'linear-gradient(165deg,#4A2A57,#231026)', 'fg' => '#F6D06A', 'deco' => '#F6D06A'],
        ['bg' => 'linear-gradient(165deg,#31C04F,#0C7328)', 'fg' => '#FFFFFF', 'deco' => '#C9F76B'],
        ['bg' => 'linear-gradient(165deg,#23534C,#0C2A26)', 'fg' => '#EBD9A6', 'deco' => '#C9A227'],
        ['bg' => 'linear-gradient(165deg,#F7F2E5,#E7DDC7)', 'fg' => '#B85C28', 'deco' => '#E0A16A'],
        ['bg' => 'linear-gradient(165deg,#123A63,#06182C)', 'fg' => '#EAF2FF', 'deco' => '#4D8BD6'],
        ['bg' => 'linear-gradient(165deg,#7C4B3A,#4A2A1E)', 'fg' => '#F2E4D0', 'deco' => '#E08A2E'],
    ];

    protected $fillable = ['publisher_id', 'title', 'subtitle', 'slug', 'isbn', 'sku', 'edition', 'language', 'format', 'pages', 'dimensions', 'weight_kg', 'publication_date', 'publication_year', 'description', 'excerpt', 'cost_price', 'price', 'sale_price', 'currency', 'status', 'availability', 'is_featured', 'is_bestseller', 'is_new_arrival', 'is_digital', 'digital_file', 'download_limit', 'download_expiry_days', 'seo_title', 'seo_description', 'min_stock', 'max_stock', 'reorder_qty', 'safety_stock', 'lead_time_days', 'published_at'];

    protected function casts(): array
    {
        return ['publication_date' => 'date', 'published_at' => 'datetime', 'cost_price' => 'decimal:2', 'price' => 'decimal:2', 'sale_price' => 'decimal:2', 'weight_kg' => 'decimal:3', 'is_featured' => 'boolean', 'is_bestseller' => 'boolean', 'is_new_arrival' => 'boolean', 'is_digital' => 'boolean'];
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'book_author')->withPivot('sort_order');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }

    public function images(): HasMany
    {
        return $this->hasMany(BookImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(BookImage::class)->where('is_primary', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getEffectivePriceAttribute(): string
    {
        return (string) ($this->sale_price ?? $this->price);
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', BookStatus::Published->value);
    }

    #[Scope]
    protected function withReviewAggregates(Builder $query): Builder
    {
        return $query
            ->withCount(['reviews' => fn ($r) => $r->where('status', 'approved')])
            ->withAvg(['reviews' => fn ($r) => $r->where('status', 'approved')], 'rating');
    }

    /**
     * Resolve the public URL for a stored cover path or external URL.
     */
    public static function resolveImageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Shape the book into the array consumed by the storefront JavaScript.
     *
     * @return array<string, mixed>
     */
    public function toStorefrontArray(): array
    {
        $price = (float) $this->effective_price;
        $old = (float) $this->price;
        $discount = $this->sale_price && $old > 0 ? (int) round((1 - $price / $old) * 100) : 0;
        $primaryPath = $this->relationLoaded('images')
            ? ($this->images->firstWhere('is_primary', true)?->path ?? $this->images->first()?->path)
            : null;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'url' => route('books.show', $this->slug),
            'title' => $this->title,
            'author' => $this->authors->pluck('name')->join(', ') ?: 'Nakala Supply',
            'kicker' => $this->subtitle ?: ($this->format ?: 'Nakala Supply'),
            'price' => $price,
            'old' => $old,
            'rating' => round((float) ($this->reviews_avg_rating ?? 4.7), 1),
            'reviews' => (int) ($this->reviews_count ?? 0),
            'tag' => $discount > 0 ? '-'.$discount.'%' : null,
            'coverUrl' => self::resolveImageUrl($primaryPath),
            'cover' => self::STOREFRONT_COVERS[$this->id % count(self::STOREFRONT_COVERS)],
        ];
    }
}
