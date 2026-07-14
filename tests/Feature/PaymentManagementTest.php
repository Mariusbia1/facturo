<?php

use App\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;

test('a payment updates the invoice balance and status', function () {
    $user = User::factory()->create();
    $client = Client::factory()->for($user)->create();
    $invoice = Invoice::factory()->for($user)->for($client)->create([
        'total' => 118000,
        'paid_amount' => 0,
        'status' => InvoiceStatus::Pending,
    ]);

    $this->actingAs($user)->post(route('payments.store'), [
        'invoice_id' => $invoice->id,
        'amount' => 118000,
        'paid_at' => now()->format('Y-m-d'),
        'method' => 'Virement bancaire',
        'reference' => 'VIR-001',
    ])->assertRedirectToRoute('payments.index');

    $payment = Payment::query()->firstOrFail();
    $invoice->refresh();

    expect($payment->user_id)->toBe($user->id)
        ->and($invoice->paid_amount)->toBe('118000.00')
        ->and($invoice->status)->toBe(InvoiceStatus::Paid);
});

test('a payment cannot exceed the outstanding invoice balance', function () {
    $user = User::factory()->create();
    $client = Client::factory()->for($user)->create();
    $invoice = Invoice::factory()->for($user)->for($client)->create(['total' => 100000, 'paid_amount' => 75000]);

    $this->actingAs($user)->post(route('payments.store'), [
        'invoice_id' => $invoice->id,
        'amount' => 30000,
        'paid_at' => now()->format('Y-m-d'),
        'method' => 'Espèces',
    ])->assertSessionHasErrors('amount');

    expect(Payment::query()->exists())->toBeFalse();
});
