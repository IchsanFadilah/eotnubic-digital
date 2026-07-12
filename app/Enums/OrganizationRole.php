<?php

namespace App\Enums;

enum OrganizationRole: string
{
    case KepalaDesa = 'kepala_desa';
    case Sekretaris = 'sekretaris';
    case Bendahara = 'bendahara';
    case Kasi = 'kasi';
    case Staff = 'staff';

    public function label(): string
    {
        return match ($this) {
            self::KepalaDesa => 'Kepala Desa',
            self::Sekretaris => 'Sekretaris',
            self::Bendahara => 'Bendahara',
            self::Kasi => 'Kasi',
            self::Staff => 'Staff',
        };
    }
}
