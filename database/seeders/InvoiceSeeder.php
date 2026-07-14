<?php

namespace Database\Seeders;

use App\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrFail();
        $clients = Client::query()->whereBelongsTo($user)->get();

        foreach (range(1, 12) as $number) {
            $invoice = Invoice::factory()->create([
                'user_id' => $user->id,
                'client_id' => $clients->random()->id,
                'number' => sprintf('FAC-%s-%03d', now()->year, $number),
                'status' => $number <= 7 ? InvoiceStatus::Paid : InvoiceStatus::Pending,
                'paid_amount' => $number <= 7 ? 118000 : 0,
            ]);

            $invoice->items()->create([
                'description' => 'Prestation de services',
                'quantity' => 1,
                'unit_price' => 100000,
                'total' => 100000,
                'position' => 0,
            ]);
        }
    }
}
