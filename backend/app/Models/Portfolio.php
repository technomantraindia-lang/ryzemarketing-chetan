<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'category',
        'category_label',
        'short_description',
        'industry',
        'client_requirement',
        'our_solution',
        'execution',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const CATEGORIES = [
        'personalised-inputs' => 'Gimmicks',
        'corporate-gifting' => 'Corporate Gifting',
        'events-exhibitions' => 'Events & Exhibitions',
        'branding-marketing' => 'Branding & Marketing',
    ];

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }
        return asset($this->image_path);
    }
}
