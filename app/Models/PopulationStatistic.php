<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopulationStatistic extends Model
{
    protected $fillable = [
        'label',
        'value',
        'unit',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
