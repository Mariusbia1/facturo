<?php

use App\Contracts\ExchangeRateProvider;
use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Cache::flush();
    Http::preventStrayRequests();
});

test('the official bceao usd rate is parsed and cached', function () {
    Http::fake([
        config('services.bceao.exchange_rates_url') => Http::response(<<<'HTML'
            <h2>Cours des devises du lundi 13 juillet 2026</h2>
            <table>
                <tr><td>Euro</td><td>655,9570</td></tr>
                <tr><td>Dollar us</td><td>573,8900</td></tr>
                <tr><td>Yen japonais</td><td>3,5733</td></tr>
            </table>
        HTML),
    ]);

    $provider = app(ExchangeRateProvider::class);

    expect($provider->usdToXof())->toBe(573.89)
        ->and($provider->usdToXof())->toBe(573.89);

    Http::assertSentCount(1);
});

test('the settings rate can be refreshed from bceao', function () {
    Http::fake([
        config('services.bceao.exchange_rates_url') => Http::response(
            '<table><tr><td>Dollar us</td><td>580,2500</td></tr></table>',
        ),
    ]);

    $user = User::factory()->create();
    $settings = CompanySetting::factory()->for($user)->create([
        'usd_exchange_rate_to_xof' => 570,
        'usd_exchange_rate_updated_at' => now()->subDay(),
    ]);

    $this->actingAs($user)
        ->post(route('settings.exchange-rate.refresh'))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($settings->fresh()->usd_exchange_rate_to_xof)->toBe('580.25000000')
        ->and($settings->fresh()->usd_exchange_rate_updated_at)->not->toBeNull();
});

test('the last saved rate is preserved when bceao is unavailable', function () {
    Http::fake([
        config('services.bceao.exchange_rates_url') => Http::response(status: 503),
    ]);

    $user = User::factory()->create();
    $settings = CompanySetting::factory()->for($user)->create([
        'usd_exchange_rate_to_xof' => 570,
        'usd_exchange_rate_updated_at' => now()->subDay(),
    ]);

    $this->actingAs($user)
        ->post(route('settings.exchange-rate.refresh'))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($settings->fresh()->usd_exchange_rate_to_xof)->toBe('570.00000000');
});
