<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RwUnit extends Model
{
    protected $fillable = [
        'name',
        'chairman_name',
        'rt_count',
        'population',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'rt_count' => 'integer',
            'population' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function rtUnits(): HasMany
    {
        return $this->hasMany(RtUnit::class)->orderBy('sort_order');
    }
}
