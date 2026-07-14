<?php

use App\Currency;
use App\Models\CompanySetting;
use App\Models\Invoice;
use App\Support\CurrencyConverter;

test('it converts invoice amounts through their historical xof rate', function () {
    $converter = new CurrencyConverter;
    $settings = new CompanySetting([
        'currency' => Currency::Xof,
        'usd_exchange_rate_to_xof' => 600,
    ]);
    $invoice = new Invoice([
        'currency' => Currency::Usd,
        'exchange_rate_to_xof' => 575,
    ]);

    expect($converter->convertInvoiceAmount($invoice, 100, Currency::Xof, $settings))->toBe(57500.0)
        ->and($converter->convertInvoiceAmount($invoice, 100, Currency::Usd, $settings))->toBe(95.83)
        ->and($converter->convert(100, CurrencyConverter::EUR_TO_XOF, Currency::Xof))->toBe(65000.0);
});

test('it exposes the official euro parity and the configurable usd rate', function () {
    $converter = new CurrencyConverter;
    $settings = new CompanySetting(['usd_exchange_rate_to_xof' => 580.5]);

    expect($converter->defaultRates($settings))->toBe([
        'XOF' => 1.0,
        'EUR' => 650.0,
        'USD' => 580.5,
    ])->and($converter->invoiceRateToXof(Currency::Eur, 999))->toBe(650.0)
        ->and($converter->invoiceRateToXof(Currency::Xof, 999))->toBe(1.0)
        ->and($converter->invoiceRateToXof(Currency::Usd, 580.5))->toBe(580.5);
});
