<?php

namespace App\Enums;

enum VisitRequestStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Novo',
            self::Contacted => 'Contactado',
            self::Closed => 'Fechado',
        };
    }
}