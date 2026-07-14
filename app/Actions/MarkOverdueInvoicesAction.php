<?php

namespace App\Actions;

use App\InvoiceStatus;
use App\Models\User;

class MarkOverdueInvoicesAction
{
    public function handle(User $user): int
    {
        return $user->invoices()
            ->where('status', InvoiceStatus::Pending)
            ->whereDate('due_date', '<', today())
            ->whereColumn('paid_amount', '<', 'total')
            ->update(['status' => InvoiceStatus::Overdue]);
    }
}
