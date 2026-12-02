<?php

namespace Modules\Products\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['image_path', 'alt_text', 'alt_text_en', 'sort_order', 'is_visible'];

    protected $casts = ['sort_order' => 'integer', 'is_visible' => 'boolean'];

    public function scopeInDisplayOrder(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return asset('storage/' . $this->image_path);
    }

    public function altTextFor(string $locale): string
    {
        return $locale === 'en' && $this->alt_text_en ? $this->alt_text_en : $this->alt_text;
    }
}
