<?php

namespace App\Models;

use App\Enums\InstitutionType;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Institution extends Model
{
    protected $fillable = [
        'type',
        'name',
        'slug',
        'profile',
        'vision',
        'mission',
        'contact_phone',
        'contact_email',
        'contact_address',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'type' => InstitutionType::class,
            'is_published' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });

        static::updating(function (self $model): void {
            if ($model->isDirty('name') && ! $model->isDirty('slug')) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function officers(): HasMany
    {
        return $this->hasMany(InstitutionOfficer::class)->orderBy('sort_order');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(InstitutionActivity::class)->orderBy('sort_order');
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
