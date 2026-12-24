<?php

namespace App\Enums;

enum OrderStatus: string
{
    case A_TRAITER = 'a_traiter';
    case EN_COUTURE = 'en_couture';
    case TERMINE = 'termine';
    case LIVRE = 'livre';

    public function label(): string
    {
        return match ($this) {
            self::A_TRAITER => 'À traiter',
            self::EN_COUTURE => 'En couture',
            self::TERMINE => 'Terminé',
            self::LIVRE => 'Livré',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}