<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('invoices')
            ->where('currency', 'EUR')
            ->update(['exchange_rate_to_xof' => 650]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('invoices')
            ->where('currency', 'EUR')
            ->update(['exchange_rate_to_xof' => 655.957]);
    }
};
