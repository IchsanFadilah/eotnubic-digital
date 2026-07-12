<?php

namespace App\Models;

use App\Concerns\HasSlugRouteBinding;
use App\Enums\AgendaCategory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AgendaEvent extends Model
{
    use HasSlugRouteBinding;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'category',
        'start_at',
        'end_at',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'category' => AgendaCategory::class,
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        static::updating(function (self $model): void {
            if ($model->isDirty('title') && ! $model->isDirty('slug')) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
