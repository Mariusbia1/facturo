<?php

use App\Currency;
use App\InvoiceStatus;
use App\Models\Client;
use App\Models\CompanySetting;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\User;

test('an invoice is calculated and numbered on the server', function () {
    $user = User::factory()->create();
    CompanySetting::factory()->for($user)->create([
        'invoice_prefix' => 'FAC',
        'next_invoice_number' => 1,
        'currency' => 'XOF',
    ]);
    $client = Client::factory()->for($user)->create();

    $response = $this->actingAs($user)->post(route('invoices.store'), [
        'number' => 'FAC-2026-0006',
        'client_id' => $client->id,
        'currency' => Currency::Eur->value,
        'exchange_rate_to_xof' => 999,
        'status' => InvoiceStatus::Pending->value,
        'issue_date' => '2026-07-13',
        'due_date' => '2026-07-28',
        'tax_rate' => 18,
        'notes' => 'Merci.',
        'payment_terms' => 'Paiement sous 15 jours.',
        'items' => [
            ['description' => 'Identité visuelle', 'quantity' => 2, 'unit_price' => 75000],
            ['description' => 'Conseil', 'quantity' => 1, 'unit_price' => 50000],
        ],
    ]);

    $invoice = Invoice::query()->firstOrFail();
    $response->assertRedirectToRoute('invoices.show', $invoice);

    expect($invoice->number)->toBe('FAC-2026-0006')
        ->and($invoice->currency)->toBe(Currency::Eur)
        ->and($invoice->exchange_rate_to_xof)->toBe('650.00000000')
        ->and($invoice->subtotal)->toBe('200000.00')
        ->and($invoice->tax_amount)->toBe('36000.00')
        ->and($invoice->total)->toBe('236000.00')
        ->and($invoice->items)->toHaveCount(2)
        ->and($user->companySetting->fresh()->next_invoice_number)->toBe(7);
});

test('a client belonging to another user cannot be invoiced', function () {
    $user = User::factory()->create();
    CompanySetting::factory()->for($user)->create();
    $otherClient = Client::factory()->create();

    $this->actingAs($user)->post(route('invoices.store'), [
        'number' => 'FAC-2026-0001',
        'client_id' => $otherClient->id,
        'currency' => Currency::Xof->value,
        'exchange_rate_to_xof' => 1,
        'status' => InvoiceStatus::Pending->value,
        'issue_date' => now()->format('Y-m-d'),
        'due_date' => now()->addDays(15)->format('Y-m-d'),
        'tax_rate' => 18,
        'items' => [['description' => 'Conseil', 'quantity' => 1, 'unit_price' => 50000]],
    ])->assertSessionHasErrors('client_id');

    expect(Invoice::query()->whereBelongsTo($user)->exists())->toBeFalse();
});

test('an unpaid invoice becomes overdue after its due date', function () {
    $user = User::factory()->create();
    CompanySetting::factory()->for($user)->create();
    $client = Client::factory()->for($user)->create();
    $invoice = Invoice::factory()->for($user)->for($client)->create([
        'status' => InvoiceStatus::Pending,
        'due_date' => now()->subDay(),
        'paid_amount' => 0,
    ]);

    $this->actingAs($user)->get(route('dashboard'))->assertOk();

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Overdue);
});

test('an invoice can be downloaded as a non-empty PDF file', function () {
    $user = User::factory()->create();
    CompanySetting::factory()->for($user)->create();
    $client = Client::factory()->for($user)->create();
    $invoice = Invoice::factory()->for($user)->for($client)->create();
    InvoiceItem::factory()->for($invoice)->create();

    $response = $this->actingAs($user)->get(route('invoices.download', $invoice));

    $response->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    expect($response->getContent())
        ->toStartWith('%PDF')
        ->and(mb_strlen($response->getContent(), '8bit'))->toBeGreaterThan(1000);
});
