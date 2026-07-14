<?php

namespace App\Http\Controllers;

use App\Actions\CreateInvoiceAction;
use App\Actions\MarkOverdueInvoicesAction;
use App\Actions\RefreshUsdExchangeRateAction;
use App\Actions\UpdateInvoiceAction;
use App\Currency;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\InvoiceStatus;
use App\Models\CompanySetting;
use App\Models\Invoice;
use App\Support\CurrencyConverter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    public function __construct(
        private MarkOverdueInvoicesAction $markOverdueInvoices,
        private CurrencyConverter $currencyConverter,
        private RefreshUsdExchangeRateAction $refreshUsdExchangeRate,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Invoice::class);
        $this->markOverdueInvoices->handle($request->user());

        $status = $request->validate([
            'status' => ['nullable', Rule::enum(InvoiceStatus::class)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $invoices = $request->user()->invoices()
            ->with('client')
            ->when($status['status'] ?? null, fn ($query, string $value) => $query->where('status', $value))
            ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                $search = '%'.$request->string('search')->trim().'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('number', 'like', $search)
                        ->orWhereHas('client', fn ($query) => $query->where('name', 'like', $search));
                });
            })
            ->latest('issue_date')
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Invoice::class);

        $settings = CompanySetting::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['company_name' => $request->user()->name, 'email' => $request->user()->email],
        );
        $this->refreshUsdExchangeRate->handle($settings);
        $settings->refresh();

        return view('invoices.create', [
            'clients' => $request->user()->clients()->orderBy('name')->get(),
            'currencies' => Currency::cases(),
            'settings' => $settings,
            'currencyRates' => $this->currencyConverter->defaultRates($settings),
            'suggestedNumber' => $this->suggestedNumber($request, $settings),
        ]);
    }

    public function store(StoreInvoiceRequest $request, CreateInvoiceAction $createInvoice): RedirectResponse
    {
        $invoice = $createInvoice->handle($request->user(), $request->validated());

        return redirect()->route('invoices.show', $invoice)->with('success', 'Facture créée avec succès.');
    }

    public function show(Request $request, Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);
        $this->markOverdueInvoices->handle($request->user());
        $invoice->refresh();

        return view('invoices.show', [
            'invoice' => $invoice->load(['client', 'items', 'payments']),
            'settings' => $request->user()->companySetting,
        ]);
    }

    public function edit(Request $request, Invoice $invoice): View
    {
        Gate::authorize('update', $invoice);
        $this->markOverdueInvoices->handle($request->user());
        $invoice->refresh();

        return view('invoices.edit', [
            'invoice' => $invoice->load('items'),
            'clients' => $request->user()->clients()->orderBy('name')->get(),
            'currencies' => Currency::cases(),
            'settings' => $request->user()->companySetting,
            'currencyRates' => $this->currencyConverter->defaultRates($request->user()->companySetting),
            'suggestedNumber' => $invoice->number,
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice, UpdateInvoiceAction $updateInvoice): RedirectResponse
    {
        $updateInvoice->handle($invoice, $request->validated());

        return redirect()->route('invoices.show', $invoice)->with('success', 'Facture mise à jour.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('delete', $invoice);
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Facture supprimée.');
    }

    public function printable(Request $request, Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);
        $this->markOverdueInvoices->handle($request->user());
        $invoice->refresh();

        return view('invoices.print', [
            'invoice' => $invoice->load(['client', 'items']),
            'settings' => $request->user()->companySetting,
        ]);
    }

    public function download(Request $request, Invoice $invoice): Response
    {
        Gate::authorize('view', $invoice);
        $this->markOverdueInvoices->handle($request->user());
        $invoice->refresh()->load(['client', 'items']);

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'settings' => $request->user()->companySetting,
        ])->setPaper('a4');

        $filename = preg_replace('/[^A-Za-z0-9._-]/', '-', $invoice->number).'.pdf';

        return $pdf->download($filename);
    }

    private function suggestedNumber(Request $request, CompanySetting $settings): string
    {
        $nextInvoiceNumber = $settings->next_invoice_number;

        do {
            $number = sprintf(
                '%s-%d-%04d',
                mb_strtoupper($settings->invoice_prefix),
                now()->year,
                $nextInvoiceNumber,
            );
            $nextInvoiceNumber++;
        } while ($request->user()->invoices()->where('number', $number)->exists());

        return $number;
    }
}
