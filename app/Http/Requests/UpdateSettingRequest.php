<?php

namespace App\Http\Requests;

use App\Currency;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account' => ['nullable', 'string', 'max:255'],
            'bank_swift' => ['nullable', 'string', 'max:50'],
            'currency' => ['required', Rule::enum(Currency::class)],
            'invoice_prefix' => ['required', 'alpha_num:ascii', 'max:10'],
            'next_invoice_number' => ['required', 'integer', 'min:1'],
            'default_tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'payment_terms_days' => ['required', 'integer', 'min:0', 'max:365'],
            'payment_terms' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
