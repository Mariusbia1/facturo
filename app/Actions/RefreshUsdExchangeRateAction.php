<?php

namespace App\Actions;

use App\Contracts\ExchangeRateProvider;
use App\Models\CompanySetting;

class RefreshUsdExchangeRateAction
{
    public function __construct(private ExchangeRateProvider $exchangeRateProvider) {}

    public function handle(CompanySetting $settings, bool $forceRefresh = false): bool
    {
        if (! $forceRefresh && $settings->usd_exchange_rate_updated_at?->isAfter(now()->subHours(6))) {
            return true;
        }

        $rate = $this->exchangeRateProvider->usdToXof($forceRefresh);

        if ($rate === null) {
            return false;
        }

        $settings->update([
            'usd_exchange_rate_to_xof' => $rate,
            'usd_exchange_rate_updated_at' => now(),
        ]);

        return true;
    }
}
