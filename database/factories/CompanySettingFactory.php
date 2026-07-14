<?php

namespace Database\Factories;

use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanySetting>
 */
class CompanySettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_name' => fake()->company(),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'tax_number' => fake()->numerify('#############'),
            'address' => fake()->streetAddress(),
            'city' => 'Cotonou',
            'country' => 'Bénin',
            'bank_name' => 'Banque Atlantique',
            'bank_account' => fake()->iban('BJ'),
            'bank_swift' => 'ATBJBJBJ',
            'currency' => 'XOF',
            'usd_exchange_rate_to_xof' => 573.89,
            'usd_exchange_rate_updated_at' => now(),
            'invoice_prefix' => 'FAC',
            'next_invoice_number' => 25,
            'default_tax_rate' => 18,
            'payment_terms_days' => 15,
            'payment_terms' => 'Paiement par virement bancaire au plus tard à la date d’échéance.',
        ];
    }
}
