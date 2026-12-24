<?php

namespace App\Enums;

enum PaymentType: string
{
    case ACOMPTE = 'acompte';
    case SOLDE = 'solde';
    case REMBOURSEMENT = 'remboursement';

    public function label(): string
    {
        return match ($this) {
            self::ACOMPTE => 'Acompte',
            self::SOLDE => 'Solde',
            self::REMBOURSEMENT => 'Remboursement',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}