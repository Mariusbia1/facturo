<?php

namespace Database\Factories;

use App\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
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
            'client_id' => fn (array $attributes) => Client::factory()->create(['user_id' => $attributes['user_id']])->id,
            'number' => fake()->unique()->numerify('FAC-2026-####'),
            'status' => InvoiceStatus::Pending,
            'issue_date' => now()->subDays(fake()->numberBetween(1, 45)),
            'due_date' => now()->addDays(fake()->numberBetween(1, 30)),
            'currency' => 'XOF',
            'exchange_rate_to_xof' => 1,
            'subtotal' => 100000,
            'tax_rate' => 18,
            'tax_amount' => 18000,
            'total' => 118000,
            'paid_amount' => 0,
            'notes' => fake()->optional()->sentence(),
            'payment_terms' => 'Paiement par virement bancaire à la date d’échéance.',
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => InvoiceStatus::Paid,
            'paid_amount' => 118000,
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'status' => InvoiceStatus::Overdue,
            'due_date' => now()->subDays(5),
        ]);
    }
}
