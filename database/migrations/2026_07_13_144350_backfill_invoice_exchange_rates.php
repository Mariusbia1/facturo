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
        DB::table('invoices')->where('currency', 'XOF')->update(['exchange_rate_to_xof' => 1]);
        DB::table('invoices')->where('currency', 'EUR')->update(['exchange_rate_to_xof' => 655.957]);
        DB::table('invoices')->where('currency', 'USD')->update(['exchange_rate_to_xof' => 573.89]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('invoices')->update(['exchange_rate_to_xof' => 1]);
    }
};
