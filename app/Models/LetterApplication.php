<?php

namespace App\Models;

use App\Enums\LetterApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LetterApplication extends Model
{
    protected $fillable = [
        'tracking_number',
        'letter_type_id',
        'applicant_name',
        'applicant_nik',
        'applicant_phone',
        'applicant_address',
        'purpose',
        'additional_data',
        'status',
        'rejection_reason',
        'admin_notes',
        'pdf_path',
        'processed_at',
        'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'additional_data' => 'array',
            'status' => LetterApplicationStatus::class,
            'processed_at' => 'datetime',
        ];
    }

    public function letterType(): BelongsTo
    {
        return $this->belongsTo(LetterType::class);
    }

    public function processedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public static function generateTrackingNumber(): string
    {
        do {
            $number = 'SRT-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (static::query()->where('tracking_number', $number)->exists());

        return $number;
    }
}
