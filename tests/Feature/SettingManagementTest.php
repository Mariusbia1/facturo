<?php

use App\Models\CompanySetting;
use App\Models\User;

test('company settings can be saved', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('settings.update'), [
        'company_name' => 'Biaou Studio',
        'email' => 'contact@biaou.test',
        'phone' => '+229 01 00 00 00 00',
        'tax_number' => '3202412345678',
        'address' => 'Haie Vive',
        'city' => 'Cotonou',
        'country' => 'Bénin',
        'bank_name' => 'Banque Atlantique',
        'bank_account' => 'BJ6601001000000000000000',
        'bank_swift' => 'ATBJBJBJ',
        'currency' => 'XOF',
        'invoice_prefix' => 'FAC',
        'next_invoice_number' => 42,
        'default_tax_rate' => 18,
        'payment_terms_days' => 15,
        'payment_terms' => 'Paiement sous 15 jours.',
    ])->assertRedirect();

    $settings = CompanySetting::query()->firstOrFail();
    expect($settings->user_id)->toBe($user->id)
        ->and($settings->company_name)->toBe('Biaou Studio')
        ->and($settings->next_invoice_number)->toBe(42);
});
