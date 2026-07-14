<?php

namespace App\Actions;

use App\Currency;
use App\InvoiceStatus;
use App\Models\CompanySetting;
use App\Models\Invoice;
use App\Models\User;
use App\Support\CurrencyConverter;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class CreateInvoiceAction
{
    public function __construct(private CurrencyConverter $currencyConverter) {}

    /** @param array<string, mixed> $data */
    public function handle(User $user, array $data): Invoice
    {
        return DB::transaction(function () use ($user, $data): Invoice {
            $settings = CompanySetting::query()->firstOrCreate(
                ['user_id' => $user->id],
                ['company_name' => $user->name, 'email' => $user->email],
            );

            $settings = CompanySetting::query()->lockForUpdate()->findOrFail($settings->id);
            $number = mb_strtoupper($data['number']);
            $this->advanceAutomaticNumber($settings, $number, CarbonImmutable::parse($data['issue_date'])->year);

            $items = $this->calculateItems($data['items']);
            $subtotal = array_sum(array_column($items, 'total'));
            $taxAmount = round($subtotal * ((float) $data['tax_rate'] / 100), 2);

            $invoice = $user->invoices()->create([
                'client_id' => $data['client_id'],
                'number' => $number,
                'status' => $data['status'] === InvoiceStatus::Draft->value
                    ? InvoiceStatus::Draft
                    : (CarbonImmutable::parse($data['due_date'])->isPast() ? InvoiceStatus::Overdue : InvoiceStatus::Pending),
                'issue_date' => $data['issue_date'],
                'due_date' => $data['due_date'],
                'currency' => $data['currency'],
                'exchange_rate_to_xof' => $this->currencyConverter->invoiceRateToXof(
                    Currency::from($data['currency']),
                    $data['exchange_rate_to_xof'],
                ),
                'subtotal' => $subtotal,
                'tax_rate' => $data['tax_rate'],
                'tax_amount' => $taxAmount,
                'total' => $subtotal + $taxAmount,
                'notes' => $data['notes'] ?? null,
                'payment_terms' => $data['payment_terms'] ?? $settings->payment_terms,
            ]);

            $invoice->items()->createMany($items);

            return $invoice->load(['client', 'items']);
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array{description: string, quantity: float, unit_price: float, total: float, position: int}>
     */
    private function calculateItems(array $items): array
    {
        return collect($items)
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
            })
            ->all();
    }

    private function advanceAutomaticNumber(CompanySetting $settings, string $number, int $year): void
    {
        $pattern = sprintf(
            '/^%s-%d-(\d+)$/i',
            preg_quote($settings->invoice_prefix, '/'),
            $year,
        );

        if (preg_match($pattern, $number, $matches) !== 1) {
            return;
        }

        $settings->update([
            'next_invoice_number' => max($settings->next_invoice_number, ((int) $matches[1]) + 1),
        ]);
    }
}
