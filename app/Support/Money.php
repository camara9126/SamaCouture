<?php

namespace App\Support;

class Money
{
    /**
     * Formate un montant en FCFA (XOF).
     * Ex: 1250 -> "1 250 FCFA"
     */
    public static function xof(float|int|string $amount, bool $withCurrency = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', ' ');

        return $withCurrency ? $formatted . ' FCFA' : $formatted;
    }

    /**
     * Formate un montant avec décimales si nécessaire.
     * Ex: 1250.5 -> "1 250,50 FCFA"
     */
    public static function xofDecimal(float|int|string $amount, bool $withCurrency = true): string
    {
        $formatted = number_format((float) $amount, 2, ',', ' ');

        return $withCurrency ? $formatted . ' FCFA' : $formatted;
    }

    /**
     * Convertit une chaîne "1 250 FCFA" ou "1250" en float.
     */
    public static function parse(string $value): float
    {
        $clean = preg_replace('/[^0-9,.-]/', '', $value);
        $clean = str_replace(',', '.', $clean);

        return (float) $clean;
    }
}