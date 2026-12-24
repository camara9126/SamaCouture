<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case ESPECE = 'espece';
    case WAVE = 'wave';
    case ORANGE_MONEY = 'orange_money';
    case CARTE = 'carte';
    case VIREMENT = 'virement';

    public function label(): string
    {
        return match ($this) {
            self::ESPECE => 'Espèces',
            self::WAVE => 'Wave',
            self::ORANGE_MONEY => 'Orange Money',
            self::CARTE => 'Carte',
            self::VIREMENT => 'Virement',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}