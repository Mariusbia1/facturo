<?php

namespace App\Http\Requests;

use App\Models\Invoice;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'invoice_id' => ['required', Rule::exists(Invoice::class, 'id')->where('user_id', $this->user()->id)],
            'amount' => ['required', 'numeric', 'gt:0'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', 'string', 'max:100'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** @return array<callable(Validator): void> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $invoice = Invoice::query()
                    ->whereBelongsTo($this->user())
                    ->find($this->integer('invoice_id'));

                if ($invoice && $this->float('amount') > $invoice->balance()) {
                    $validator->errors()->add('amount', 'Le montant dépasse le solde restant de la facture.');
                }
            },
        ];
    }
}
