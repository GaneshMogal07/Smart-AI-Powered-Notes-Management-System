<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Note extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
        'category',
        'tags',
        'summary',
        'summary_generated_at',
        'is_pinned',
        'color',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tags' => 'array',
        'is_pinned' => 'boolean',
        'summary_generated_at' => 'datetime',
    ];

    /**
     * Relationship: A note has one embedding representation.
     */
    public function embedding(): HasOne
    {
        return $this->hasOne(NoteEmbedding::class);
    }

    /**
     * Scope query to filter by search keyword.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('content', 'like', "%{$term}%")
              ->orWhere('category', 'like', "%{$term}%");
        });
    }

    /**
     * Scope query to filter by category.
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (empty($category) || $category === 'all') {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Scope query to sort pinned notes first, then latest.
     */
    public function scopePinnedFirst(Builder $query): Builder
    {
        return $query->orderBy('is_pinned', 'desc')->orderBy('updated_at', 'desc');
    }
}
