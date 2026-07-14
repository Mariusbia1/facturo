<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'user_id' => fn (array $attributes) => Invoice::findOrFail($attributes['invoice_id'])->user_id,
            'amount' => 118000,
            'paid_at' => now(),
            'method' => fake()->randomElement(['Virement bancaire', 'Mobile Money', 'Espèces']),
            'reference' => fake()->optional()->bothify('PAY-####??'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
