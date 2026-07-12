<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopulationDemographic extends Model
{
    protected $fillable = [
        'category',
        'male',
        'female',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'male' => 'integer',
            'female' => 'integer',
            'total' => 'integer',
        ];
    }
}
