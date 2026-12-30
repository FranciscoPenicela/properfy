<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Advertiser = 'advertiser';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Advertiser => 'Anunciante',
        };
    }
}