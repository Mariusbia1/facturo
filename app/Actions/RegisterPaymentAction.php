<?php

namespace App\Actions;

use App\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegisterPaymentAction
{
    /** @param array<string, mixed> $data */
    public function handle(User $user, array $data): Payment
    {
        return DB::transaction(function () use ($user, $data): Payment {
            $invoice = Invoice::query()
                ->whereBelongsTo($user)
                ->lockForUpdate()
                ->findOrFail($data['invoice_id']);

            if ((float) $data['amount'] > $invoice->balance()) {
                throw ValidationException::withMessages([
                    'amount' => 'Le montant dépasse le solde restant de la facture.',
                ]);
            }

            $payment = $user->payments()->create($data);
            $paidAmount = (float) $invoice->paid_amount + (float) $payment->amount;

            $invoice->update([
                'paid_amount' => $paidAmount,
                'status' => $paidAmount >= (float) $invoice->total
                    ? InvoiceStatus::Paid
                    : ($invoice->due_date->isPast() ? InvoiceStatus::Overdue : InvoiceStatus::Pending),
            ]);

            return $payment->load('invoice.client');
        });
    }
}
