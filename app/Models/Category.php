<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Category extends Model implements HasMedia
{
    use HasTranslations, InteractsWithMedia;

    public array $translatable = ['name', 'description'];

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'description',
        'active',
        'sort',
    ];

    protected $casts = [
        'name'          => 'array',
        'slug'          => 'string',
        'parent_id'     => 'integer',
        'description'   => 'array',
        'active'        => 'boolean',
        'sort'          => 'integer',
    ];

    public function parent(): BelongsTo 
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function scopeActive($query, $active): Builder
    {
        return $query->when(isset($active) && in_array($active, [true, false, 1, 0]), function ($query) use ($active) {
            return $query->where('active', $active);
        });
    }
}
