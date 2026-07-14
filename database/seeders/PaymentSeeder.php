<?php

namespace Database\Seeders;

use App\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Invoice::query()
            ->where('status', InvoiceStatus::Paid)
            ->each(function (Invoice $invoice): void {
                Payment::factory()->create([
                    'invoice_id' => $invoice->id,
                    'user_id' => $invoice->user_id,
                    'amount' => $invoice->total,
                ]);
            });
    }
}
