<?php

namespace App\Support;

use App\Currency;
use App\Models\CompanySetting;
use App\Models\Invoice;

class CurrencyConverter
{
    public const float EUR_TO_XOF = 650;

    public const float DEFAULT_USD_TO_XOF = 573.89;

    public function defaultRateToXof(Currency $currency, ?CompanySetting $settings = null): float
    {
        return match ($currency) {
            Currency::Xof => 1,
            Currency::Eur => self::EUR_TO_XOF,
            Currency::Usd => (float) ($settings?->usd_exchange_rate_to_xof ?? self::DEFAULT_USD_TO_XOF),
        };
    }

    public function invoiceRateToXof(Currency $currency, float|int|string $submittedRate): float
    {
        return match ($currency) {
            Currency::Xof => 1,
            Currency::Eur => self::EUR_TO_XOF,
            Currency::Usd => (float) $submittedRate,
        };
    }

    public function convert(
        float|int|string $amount,
        float|int|string $sourceRateToXof,
        Currency $targetCurrency,
        ?CompanySetting $settings = null,
    ): float {
        $targetRateToXof = $this->defaultRateToXof($targetCurrency, $settings);

        return round((float) $amount * (float) $sourceRateToXof / $targetRateToXof, 2);
    }

    public function convertInvoiceAmount(
        Invoice $invoice,
        float|int|string $amount,
        Currency $targetCurrency,
        ?CompanySetting $settings = null,
    ): float {
        return $this->convert($amount, $invoice->exchange_rate_to_xof, $targetCurrency, $settings);
    }

    /** @return array<string, float> */
    public function defaultRates(?CompanySetting $settings = null): array
    {
        return collect(Currency::cases())
            ->mapWithKeys(fn (Currency $currency): array => [
                $currency->value => $this->defaultRateToXof($currency, $settings),
            ])
            ->all();
    }
}
