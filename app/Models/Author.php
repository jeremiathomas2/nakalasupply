<?php

namespace App\Models;

use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'biography', 'photo', 'country', 'website', 'social_links', 'is_featured', 'is_active', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['social_links' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'book_author')->withPivot('sort_order');
    }
}
