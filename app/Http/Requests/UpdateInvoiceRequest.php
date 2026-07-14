<?php

namespace App\Http\Requests;

use App\Currency;
use App\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('invoice')) ?? false;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9][A-Za-z0-9._\/-]*$/', Rule::unique(Invoice::class)->where('user_id', $this->user()->id)->ignore($this->route('invoice'))],
            'client_id' => ['required', Rule::exists(Client::class, 'id')->where('user_id', $this->user()->id)],
            'currency' => ['required', Rule::enum(Currency::class)],
            'exchange_rate_to_xof' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'status' => ['required', Rule::in([InvoiceStatus::Draft->value, InvoiceStatus::Pending->value])],
            'issue_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:issue_date'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'payment_terms' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999'],
        ];
    }
}
