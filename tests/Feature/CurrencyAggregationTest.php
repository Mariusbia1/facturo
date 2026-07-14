<?php

use App\Currency;
use App\InvoiceStatus;
use App\Models\Client;
use App\Models\CompanySetting;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;

test('the dashboard and payment summary aggregate every currency', function () {
    $user = User::factory()->create();
    CompanySetting::factory()->for($user)->create([
        'currency' => Currency::Xof,
        'usd_exchange_rate_to_xof' => 600,
    ]);
    $client = Client::factory()->for($user)->create();

    $invoices = collect([
        [Currency::Xof, 1, 1000],
        [Currency::Eur, 650, 10],
        [Currency::Usd, 600, 10],
    ])->map(function (array $data) use ($user, $client): Invoice {
        return Invoice::factory()->for($user)->for($client)->create([
            'currency' => $data[0],
            'exchange_rate_to_xof' => $data[1],
            'subtotal' => $data[2],
            'tax_amount' => 0,
            'total' => $data[2],
            'paid_amount' => $data[2],
            'status' => InvoiceStatus::Paid,
        ]);
    });

    $invoices->each(function (Invoice $invoice) use ($user): void {
        Payment::factory()->for($user)->for($invoice)->create([
            'amount' => $invoice->total,
            'paid_at' => now(),
        ]);
    });

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('13 500 FCFA');

    $this->actingAs($user)->get(route('payments.index'))
        ->assertOk()
        ->assertSee('13 500 FCFA');
});
