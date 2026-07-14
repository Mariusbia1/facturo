<?php

namespace App\Http\Controllers;

use App\Actions\RefreshUsdExchangeRateAction;
use App\Currency;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Support\CurrencyConverter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function __construct(
        private CurrencyConverter $currencyConverter,
        private RefreshUsdExchangeRateAction $refreshUsdExchangeRate,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Client::class);

        $clients = $request->user()->clients()
            ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                $search = '%'.$request->string('search')->trim().'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('contact_name', 'like', $search);
                });
            })
            ->withCount('invoices')
            ->withSum('invoices as invoices_total_xof', DB::raw('total * exchange_rate_to_xof'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $settings = $request->user()->companySetting;
        if ($settings) {
            $this->refreshUsdExchangeRate->handle($settings);
            $settings->refresh();
        }
        $displayCurrency = $settings?->currency ?? Currency::Xof;
        $clients->getCollection()->each(function (Client $client) use ($displayCurrency, $settings): void {
            $client->setAttribute('converted_invoices_total', $this->currencyConverter->convert(
                $client->invoices_total_xof ?? 0,
                1,
                $displayCurrency,
                $settings,
            ));
        });

        return view('clients.index', compact('clients', 'displayCurrency'));
    }

    public function create(): View
    {
        Gate::authorize('create', Client::class);

        return view('clients.create');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $client = $request->user()->clients()->create($request->validated());

        return redirect()->route('clients.edit', $client)->with('success', 'Client créé avec succès.');
    }

    public function edit(Client $client): View
    {
        Gate::authorize('update', $client);

        return view('clients.edit', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect()->route('clients.index')->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        Gate::authorize('delete', $client);

        if ($client->invoices()->exists()) {
            return back()->with('error', 'Ce client possède des factures et ne peut pas être supprimé.');
        }

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client supprimé.');
    }
}
