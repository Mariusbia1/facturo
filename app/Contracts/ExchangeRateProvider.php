<?php

namespace App\Contracts;

interface ExchangeRateProvider
{
    public function usdToXof(bool $forceRefresh = false): ?float;
}
