<?php

use App\Models\Client;
use App\Models\CompanySetting;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;

test('every authenticated navigation page can be displayed', function () {
    $user = User::factory()->create();
    CompanySetting::factory()->for($user)->create();
    $client = Client::factory()->for($user)->create();
    $invoice = Invoice::factory()->for($user)->for($client)->create();
    InvoiceItem::factory()->for($invoice)->create();

    $this->actingAs($user);

    foreach ([
        route('dashboard'),
        route('clients.index'),
        route('clients.create'),
        route('clients.edit', $client),
        route('invoices.index'),
        route('invoices.create'),
        route('invoices.show', $invoice),
        route('invoices.edit', $invoice),
        route('invoices.print', $invoice),
        route('invoices.download', $invoice),
        route('payments.index'),
        route('settings.index'),
        route('profile.edit'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});
