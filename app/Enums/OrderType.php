<?php

namespace App\Enums;

enum OrderType: string
{
    case SUR_MESURE = 'sur_mesure';
    case PRET_A_PORTER = 'pret_a_porter';
    case RETOUCHE = 'retouche';

    public function label(): string
    {
        return match ($this) {
            self::SUR_MESURE => 'Sur mesure',
            self::PRET_A_PORTER => 'Prêt-à-porter',
            self::RETOUCHE => 'Retouche',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}