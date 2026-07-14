@extends('layouts.dashboard')

@section('title', 'Paiements')
@section('page-label', 'Paiements')

@section('content')
    <x-page-header title="Paiements" description="Enregistrez les règlements et suivez les soldes restant à encaisser." />

    <section class="mb-6 grid gap-4 sm:grid-cols-2">
        <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"><span class="grid size-10 place-items-center rounded-xl bg-lime-200">↗</span><p class="mt-5 text-sm text-stone-500">Encaissé ce mois · toutes devises converties</p><strong class="mt-2 block text-2xl">{{ $summaryCurrency->format($paidThisMonth) }}</strong></article>
        <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"><span class="grid size-10 place-items-center rounded-xl bg-orange-200">◷</span><p class="mt-5 text-sm text-stone-500">Reste à encaisser · toutes devises converties</p><strong class="mt-2 block text-2xl">{{ $summaryCurrency->format($outstandingAmount) }}</strong></article>
    </section>

    <div class="grid gap-6 2xl:grid-cols-[1fr_23rem]">
        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-100 p-5"><h2 class="font-semibold">Historique des paiements</h2><p class="mt-1 text-xs text-stone-500">Tous les règlements enregistrés</p></div>
            @if ($payments->isEmpty())
                <div class="px-6 py-16 text-center"><div class="mx-auto grid size-12 place-items-center rounded-2xl bg-lime-100">↗</div><h3 class="mt-4 font-semibold">Aucun paiement</h3><p class="mt-1 text-sm text-stone-500">Les règlements apparaîtront ici.</p></div>
            @else
                <div class="overflow-x-auto"><table class="w-full min-w-[720px] text-left text-sm"><thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500"><tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">Facture</th><th class="px-5 py-3">Client</th><th class="px-5 py-3">Mode</th><th class="px-5 py-3">Montant</th><th class="px-5 py-3"></th></tr></thead><tbody class="divide-y divide-stone-100">@foreach ($payments as $payment)<tr class="hover:bg-stone-50"><td class="px-5 py-4 text-stone-500">{{ $payment->paid_at->translatedFormat('d M Y') }}</td><td class="px-5 py-4"><a href="{{ route('invoices.show', $payment->invoice) }}" class="font-semibold hover:underline">{{ $payment->invoice->number }}</a></td><td class="px-5 py-4">{{ $payment->invoice->client->name }}</td><td class="px-5 py-4 text-stone-500">{{ $payment->method }}</td><td class="px-5 py-4 font-semibold">{{ $payment->invoice->currency->format($payment->amount) }}</td><td class="px-5 py-4 text-right"><form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Supprimer ce paiement ?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Supprimer</button></form></td></tr>@endforeach</tbody></table></div>
                <div class="border-t border-stone-100 px-5 py-4">{{ $payments->links() }}</div>
            @endif
        </div>

        <aside class="h-fit rounded-2xl bg-stone-950 p-6 text-white shadow-sm 2xl:sticky 2xl:top-28">
            <h2 class="text-lg font-semibold">Nouveau paiement</h2><p class="mt-1 text-sm text-stone-400">Associez un règlement à une facture.</p>
            @if ($openInvoices->isEmpty())
                <div class="mt-6 rounded-xl border border-white/10 bg-white/5 p-4 text-sm text-stone-400">Toutes les factures sont soldées.</div>
            @else
                <form method="POST" action="{{ route('payments.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <x-select-field name="invoice_id" label="Facture" required dark>
                        <option value="">Sélectionner</option>
                        @foreach ($openInvoices as $invoice)
                            <option value="{{ $invoice->id }}" @selected((int) old('invoice_id', request('invoice')) === $invoice->id)>{{ $invoice->number }} · {{ $invoice->client->name }} · {{ $invoice->currency->format($invoice->balance()) }}</option>
                        @endforeach
                    </x-select-field>
                    <label class="block text-sm font-medium">Montant<input type="number" name="amount" value="{{ old('amount') }}" min="1" step="1" class="mt-2 w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white" required>@error('amount')<small class="mt-1 block text-rose-300">{{ $message }}</small>@enderror</label>
                    <label class="block text-sm font-medium">Date<input type="date" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="mt-2 w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white" required></label>
                    <x-select-field name="method" label="Mode" dark>
                        <option>Virement bancaire</option>
                        <option>Mobile Money</option>
                        <option>Espèces</option>
                        <option>Chèque</option>
                    </x-select-field>
                    <label class="block text-sm font-medium">Référence<input name="reference" value="{{ old('reference') }}" class="mt-2 w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white" placeholder="Optionnel"></label>
                    <button class="w-full rounded-xl bg-lime-300 px-4 py-3 text-sm font-semibold text-stone-950">Enregistrer le paiement</button>
                </form>
            @endif
        </aside>
    </div>
@endsection
