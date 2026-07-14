<?php

namespace App\Http\Controllers;

use App\Actions\RegisterPaymentAction;
use App\Actions\MarkOverdueInvoicesAction;
use App\Actions\RefreshUsdExchangeRateAction;
use App\Currency;
use App\Http\Requests\StorePaymentRequest;
use App\InvoiceStatus;
use App\Models\Payment;
use App\Support\CurrencyConverter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private MarkOverdueInvoicesAction $markOverdueInvoices,
        private CurrencyConverter $currencyConverter,
        private RefreshUsdExchangeRateAction $refreshUsdExchangeRate,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Payment::class);
        $this->markOverdueInvoices->handle($request->user());
        $settings = $request->user()->companySetting;
        if ($settings) {
            $this->refreshUsdExchangeRate->handle($settings);
            $settings->refresh();
        }
        $summaryCurrency = $settings?->currency ?? Currency::Xof;
        $paymentsThisMonth = $request->user()->payments()
            ->with('invoice:id,exchange_rate_to_xof')
            ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->get(['id', 'invoice_id', 'amount']);
        $openInvoices = $request->user()->invoices()
            ->with('client')
            ->whereColumn('paid_amount', '<', 'total')
            ->latest('issue_date')
            ->get();

        return view('payments.index', [
            'payments' => $request->user()->payments()
                ->with('invoice.client')
                ->latest('paid_at')
                ->paginate(10),
            'openInvoices' => $openInvoices,
            'paidThisMonth' => (float) $paymentsThisMonth->sum(fn ($payment): float => $this->currencyConverter->convertInvoiceAmount($payment->invoice, $payment->amount, $summaryCurrency, $settings)),
            'outstandingAmount' => (float) $openInvoices->sum(fn ($invoice): float => $this->currencyConverter->convertInvoiceAmount($invoice, $invoice->balance(), $summaryCurrency, $settings)),
            'summaryCurrency' => $summaryCurrency,
        ]);
    }

    public function store(StorePaymentRequest $request, RegisterPaymentAction $registerPayment): RedirectResponse
    {
        $registerPayment->handle($request->user(), $request->validated());

        return redirect()->route('payments.index')->with('success', 'Paiement enregistré avec succès.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        Gate::authorize('delete', $payment);

        DB::transaction(function () use ($payment): void {
            $invoice = $payment->invoice()->lockForUpdate()->firstOrFail();
            $invoice->paid_amount = max(0, (float) $invoice->paid_amount - (float) $payment->amount);
            $invoice->status = $invoice->paid_amount >= (float) $invoice->total
                ? InvoiceStatus::Paid
                : ($invoice->due_date->isPast() ? InvoiceStatus::Overdue : InvoiceStatus::Pending);
            $invoice->save();
            $payment->delete();
        });

        return redirect()->route('payments.index')->with('success', 'Paiement supprimé.');
    }
}
