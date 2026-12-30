<?php

namespace App\Enums;

enum PropertyPurpose: string
{
    case Sale = 'sale';
    case Rent = 'rent';

    public function label(): string
    {
        return match ($this) {
            self::Sale => 'Venda',
            self::Rent => 'Arrendamento',
        };
    }
}