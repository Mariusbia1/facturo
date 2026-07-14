<?php

namespace Database\Factories;

use App\Models\InvoiceItem;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InvoiceItem>
 */
class InvoiceItemFactory extends Factory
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
            'description' => fake()->randomElement(['Conseil stratégique', 'Conception graphique', 'Développement web', 'Accompagnement mensuel']),
            'quantity' => 1,
            'unit_price' => 100000,
            'total' => 100000,
            'position' => 0,
        ];
    }
}
