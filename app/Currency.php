<?php

namespace App;

enum Currency: string
{
    case Xof = 'XOF';
    case Eur = 'EUR';
    case Usd = 'USD';

    public function label(): string
    {
        return match ($this) {
            self::Xof => 'Franc CFA (FCFA)',
            self::Eur => 'Euro (€)',
            self::Usd => 'Dollar américain ($)',
        };
    }

    public function symbol(): string
    {
        return match ($this) {
            self::Xof => 'FCFA',
            self::Eur => '€',
            self::Usd => '$',
        };
    }

    public function format(float|int|string $amount): string
    {
        $decimals = $this === self::Xof ? 0 : 2;
        $formattedAmount = number_format((float) $amount, $decimals, ',', ' ');

        return $this === self::Usd
            ? $this->symbol().$formattedAmount
            : $formattedAmount.' '.$this->symbol();
    }
}
