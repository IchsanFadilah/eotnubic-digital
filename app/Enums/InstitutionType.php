<?php

namespace App\Enums;

enum InstitutionType: string
{
    case Rtrw = 'rtrw';
    case Pkk = 'pkk';
    case KarangTaruna = 'karang_taruna';
    case Posyandu = 'posyandu';
    case Lpm = 'lpm';
    case Satlinmas = 'satlinmas';

    public function label(): string
    {
        return match ($this) {
            self::Rtrw => 'RT/RW',
            self::Pkk => 'PKK',
            self::KarangTaruna => 'Karang Taruna',
            self::Posyandu => 'Posyandu',
            self::Lpm => 'LPM',
            self::Satlinmas => 'Satlinmas',
        };
    }
}
