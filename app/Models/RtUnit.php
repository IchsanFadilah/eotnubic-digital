<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RtUnit extends Model
{
    protected $fillable = [
        'rw_unit_id',
        'name',
        'chairman_name',
        'population',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'population' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function rwUnit(): BelongsTo
    {
        return $this->belongsTo(RwUnit::class);
    }
}
