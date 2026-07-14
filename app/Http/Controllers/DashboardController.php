<?php

namespace App\Http\Controllers;

use App\Actions\MarkOverdueInvoicesAction;
use App\Actions\RefreshUsdExchangeRateAction;
use App\Currency;
use App\InvoiceStatus;
use App\Models\Invoice;
use App\Support\CurrencyConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private MarkOverdueInvoicesAction $markOverdueInvoices,
        private CurrencyConverter $currencyConverter,
        private RefreshUsdExchangeRateAction $refreshUsdExchangeRate,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Invoice::class);

        $user = $request->user();
        $this->markOverdueInvoices->handle($user);
        $settings = $user->companySetting;
        if ($settings) {
            $this->refreshUsdExchangeRate->handle($settings);
            $settings->refresh();
        }
        $dashboardCurrency = $settings?->currency ?? Currency::Xof;
        $invoices = $user->invoices();
        $paymentsThisMonth = $user->payments()
            ->with('invoice:id,exchange_rate_to_xof')
            ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->get(['id', 'invoice_id', 'amount', 'paid_at']);
        $recentInvoices = $user->invoices()->with('client')->latest()->limit(5)->get();
        $monthlyRevenue = $user->payments()
            ->with('invoice:id,exchange_rate_to_xof')
            ->where('paid_at', '>=', now()->subMonths(5)->startOfMonth())
            ->get(['id', 'invoice_id', 'amount', 'paid_at'])
            ->groupBy(fn ($payment) => $payment->paid_at->format('Y-m'));
        $openInvoices = $user->invoices()
            ->whereIn('status', [InvoiceStatus::Pending, InvoiceStatus::Overdue])
            ->get(['id', 'total', 'paid_amount', 'status', 'exchange_rate_to_xof']);

        $chart = collect(range(5, 0))
            ->map(function (int $monthsAgo) use ($monthlyRevenue, $dashboardCurrency, $settings): array {
                $month = Carbon::now()->subMonths($monthsAgo);

                return [
                    'label' => $month->translatedFormat('M'),
                    'amount' => (float) $monthlyRevenue->get($month->format('Y-m'), collect())
                        ->sum(fn ($payment): float => $this->currencyConverter->convertInvoiceAmount(
                            $payment->invoice,
                            $payment->amount,
                            $dashboardCurrency,
                            $settings,
                        )),
                ];
            })
            ->push([
                'label' => now()->translatedFormat('M'),
                'amount' => (float) $monthlyRevenue->get(now()->format('Y-m'), collect())
                    ->sum(fn ($payment): float => $this->currencyConverter->convertInvoiceAmount(
                        $payment->invoice,
                        $payment->amount,
                        $dashboardCurrency,
                        $settings,
                    )),
            ]);

        return view('dashboard.index', [
            'totalRevenue' => (float) $paymentsThisMonth->sum(fn ($payment): float => $this->currencyConverter->convertInvoiceAmount($payment->invoice, $payment->amount, $dashboardCurrency, $settings)),
            'invoiceCount' => (clone $invoices)->count(),
            'pendingAmount' => (float) $openInvoices->sum(fn (Invoice $invoice): float => $this->currencyConverter->convertInvoiceAmount($invoice, $invoice->balance(), $dashboardCurrency, $settings)),
            'overdueAmount' => (float) $openInvoices->where('status', InvoiceStatus::Overdue)->sum(fn (Invoice $invoice): float => $this->currencyConverter->convertInvoiceAmount($invoice, $invoice->balance(), $dashboardCurrency, $settings)),
            'recentInvoices' => $recentInvoices,
            'chart' => $chart,
            'chartMaximum' => max(1, (float) $chart->max('amount')),
            'dashboardCurrency' => $dashboardCurrency,
        ]);
    }
}
