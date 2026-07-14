<?php

namespace App\Services;

use App\Contracts\ExchangeRateProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class BceaoExchangeRateProvider implements ExchangeRateProvider
{
    private const string CACHE_KEY = 'exchange-rates.bceao.usd-xof';

    public function usdToXof(bool $forceRefresh = false): ?float
    {
        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY);
        }

        $rate = Cache::remember(
            self::CACHE_KEY,
            now()->addHours(6),
            fn (): float|false => $this->fetchUsdToXof() ?? false,
        );

        return is_float($rate) ? $rate : null;
    }

    private function fetchUsdToXof(): ?float
    {
        try {
            $response = Http::accept('text/html')
                ->connectTimeout(3)
                ->timeout(8)
                ->retry(2, 200, throw: false)
                ->get(config('services.bceao.exchange_rates_url'));

            if (! $response->successful()) {
                return null;
            }

            $pageText = Str::squish((string) preg_replace(
                '/<[^>]+>/',
                ' ',
                html_entity_decode($response->body()),
            ));

            if (preg_match('/Dollar\s+us\s+([0-9][0-9.,\s]*)/iu', $pageText, $matches) !== 1) {
                return null;
            }

            $rate = (float) Str::of($matches[1])
                ->replace(['.', ' '], '')
                ->replace(',', '.')
                ->trim()
                ->toString();

            return $rate >= 100 && $rate <= 2000 ? $rate : null;
        } catch (Throwable) {
            return null;
        }
    }
}
