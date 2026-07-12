<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tool extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'icon',
        'route_name',
        'accept',
        'multiple',
        'max_size_mb',
        'is_active',
        'is_featured',
        'sort_order',
        'usage_count',
    ];

    protected function casts(): array
    {
        return [
            'multiple'    => 'boolean',
            'is_active'   => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function favoritedBy(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    public function getRouteUrl(): string
    {
        if ($this->route_name && \Route::has($this->route_name)) {
            return route($this->route_name);
        }
        return '#';
    }
}
