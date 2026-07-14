<?php

namespace App\Actions;

use App\Currency;
use App\InvoiceStatus;
use App\Models\Invoice;
use App\Support\CurrencyConverter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateInvoiceAction
{
    public function __construct(private CurrencyConverter $currencyConverter) {}

    /** @param array<string, mixed> $data */
    public function handle(Invoice $invoice, array $data): Invoice
    {
        return DB::transaction(function () use ($invoice, $data): Invoice {
            if ($invoice->payments()->exists() && $invoice->currency->value !== $data['currency']) {
                throw ValidationException::withMessages([
                    'currency' => 'La devise ne peut plus être modifiée après l’enregistrement d’un paiement.',
                ]);
            }

            $items = collect($data['items'])
                ->values()
                ->map(function (array $item, int $position): array {
                    $quantity = (float) $item['quantity'];
                    $unitPrice = (float) $item['unit_price'];

                    return [
                        'description' => $item['description'],
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total' => round($quantity * $unitPrice, 2),
                        'position' => $position,
                    ];
                });

            $subtotal = $items->sum('total');
            $taxAmount = round($subtotal * ((float) $data['tax_rate'] / 100), 2);
            $total = $subtotal + $taxAmount;

            if ((float) $invoice->paid_amount > $total) {
                throw ValidationException::withMessages([
                    'items' => 'Le total ne peut pas être inférieur au montant déjà payé.',
                ]);
            }

            $status = (float) $invoice->paid_amount >= $total
                ? InvoiceStatus::Paid
                : (CarbonImmutable::parse($data['due_date'])->isPast() ? InvoiceStatus::Overdue : $data['status']);

            $invoice->update([
                'number' => mb_strtoupper($data['number']),
                'client_id' => $data['client_id'],
                'currency' => $data['currency'],
                'exchange_rate_to_xof' => $this->currencyConverter->invoiceRateToXof(
                    Currency::from($data['currency']),
                    $data['exchange_rate_to_xof'],
                ),
                'status' => $status,
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'subtotal' => $subtotal,
                'tax_rate' => $data['tax_rate'],
                'tax_amount' => $taxAmount,
                'total' => $total,
                'notes' => $data['notes'] ?? null,
                'payment_terms' => $data['payment_terms'] ?? null,
            ]);

            $invoice->items()->delete();
            $invoice->items()->createMany($items->all());

            return $invoice->load(['client', 'items']);
        });
    }
}
