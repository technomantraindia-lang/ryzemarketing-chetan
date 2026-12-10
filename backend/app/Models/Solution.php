<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Solution extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'detail_heading',
        'detail_content',
        'highlights',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }
        return asset($this->image_path);
    }

    public function getHighlightsListAttribute(): array
    {
        if (!$this->highlights) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->highlights))));
    }

    public function items(): HasMany
    {
        return $this->hasMany(SolutionItem::class)->orderBy('sort_order')->latest();
    }

    public function media(): HasMany
    {
        return $this->hasMany(SolutionMedia::class)->orderBy('sort_order')->latest();
    }
}
