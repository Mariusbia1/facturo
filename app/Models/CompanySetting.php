<?php

namespace App\Models;

use App\Currency;
use Database\Factories\CompanySettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'company_name', 'email', 'phone', 'tax_number', 'address', 'city', 'country', 'bank_name', 'bank_account', 'bank_swift', 'currency', 'usd_exchange_rate_to_xof', 'usd_exchange_rate_updated_at', 'invoice_prefix', 'next_invoice_number', 'default_tax_rate', 'payment_terms_days', 'payment_terms'])]
class CompanySetting extends Model
{
    /** @use HasFactory<CompanySettingFactory> */
    use HasFactory;

    protected $attributes = [
        'country' => 'Bénin',
        'currency' => 'XOF',
        'usd_exchange_rate_to_xof' => 573.89,
        'invoice_prefix' => 'FAC',
        'next_invoice_number' => 1,
        'default_tax_rate' => 18,
        'payment_terms_days' => 15,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'currency' => Currency::class,
            'usd_exchange_rate_to_xof' => 'decimal:8',
            'usd_exchange_rate_updated_at' => 'datetime',
            'default_tax_rate' => 'decimal:2',
        ];
    }
}
