<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Seeder;

class InvoiceItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Invoice::query()->doesntHave('items')->each(function (Invoice $invoice): void {
            InvoiceItem::factory()->for($invoice)->create();
        });
    }
}
