<?php

namespace App\Enums;

enum AgendaCategory: string
{
    case Sosial = 'sosial';
    case Pemerintahan = 'pemerintahan';
    case Pendidikan = 'pendidikan';
    case Kesehatan = 'kesehatan';
    case Ekonomi = 'ekonomi';
    case Budaya = 'budaya';
    case Lainnya = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Sosial => 'Sosial',
            self::Pemerintahan => 'Pemerintahan',
            self::Pendidikan => 'Pendidikan',
            self::Kesehatan => 'Kesehatan',
            self::Ekonomi => 'Ekonomi',
            self::Budaya => 'Budaya',
            self::Lainnya => 'Lainnya',
        };
    }
}
