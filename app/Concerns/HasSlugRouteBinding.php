<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Model;

trait HasSlugRouteBinding
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return static::query()
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->published()
            ->first();
    }
}
