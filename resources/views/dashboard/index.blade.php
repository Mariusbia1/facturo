@extends('layouts.dashboard')

@section('title', 'Tableau de bord')
@section('page-label', 'Vue générale')

@section('content')
    <x-page-header title="Bonjour {{ str(auth()->user()->name)->before(' ') }} 👋" description="Voici la santé financière de votre activité en temps réel.">
        <x-slot:actions>
            <a href="{{ route('clients.create') }}" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold shadow-sm hover:bg-stone-50">Ajouter un client</a>
        </x-slot:actions>
    </x-page-header>

    <section class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
        @foreach ([
            ['label' => 'Encaissé ce mois', 'value' => $dashboardCurrency->format($totalRevenue), 'note' => 'Toutes devises converties', 'color' => 'bg-lime-300'],
            ['label' => 'Factures émises', 'value' => $invoiceCount, 'note' => 'Depuis la création', 'color' => 'bg-orange-200'],
            ['label' => 'À encaisser', 'value' => $dashboardCurrency->format($pendingAmount), 'note' => 'Toutes devises converties', 'color' => 'bg-sky-200'],
            ['label' => 'En retard', 'value' => $dashboardCurrency->format($overdueAmount), 'note' => 'Toutes devises converties', 'color' => 'bg-rose-200'],
        ] as $stat)
            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4"><span class="grid size-10 place-items-center rounded-xl {{ $stat['color'] }}"><span class="size-2 rounded-full bg-stone-950"></span></span><span class="text-xs font-medium text-stone-400">30 jours</span></div>
                <p class="mt-6 text-sm text-stone-500">{{ $stat['label'] }}</p>
                <strong class="mt-2 block text-2xl tracking-tight">{{ $stat['value'] }}</strong>
                <p class="mt-2 text-xs text-stone-400">{{ $stat['note'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 2xl:grid-cols-[1.45fr_1fr]">
        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-stone-100 p-5">
                <div><h2 class="font-semibold">Factures récentes</h2><p class="mt-1 text-xs text-stone-500">Vos cinq dernières factures</p></div>
                <a href="{{ route('invoices.index') }}" class="text-sm font-semibold underline decoration-stone-300 underline-offset-4">Tout voir</a>
            </div>
            @if ($recentInvoices->isEmpty())
                <div class="px-6 py-16 text-center"><div class="mx-auto grid size-12 place-items-center rounded-2xl bg-stone-100 text-xl">▤</div><h3 class="mt-4 font-semibold">Aucune facture</h3><p class="mt-1 text-sm text-stone-500">Créez votre première facture pour démarrer.</p><a href="{{ route('invoices.create') }}" class="mt-5 inline-block rounded-xl bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white">Créer une facture</a></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500"><tr><th class="px-5 py-3">Facture</th><th class="px-5 py-3">Client</th><th class="px-5 py-3">Montant</th><th class="px-5 py-3">Statut</th></tr></thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($recentInvoices as $invoice)
                                <tr class="transition hover:bg-stone-50"><td class="px-5 py-4"><a href="{{ route('invoices.show', $invoice) }}" class="font-semibold hover:underline">{{ $invoice->number }}</a><small class="mt-1 block text-stone-400">{{ $invoice->issue_date->translatedFormat('d M Y') }}</small></td><td class="px-5 py-4">{{ $invoice->client->name }}</td><td class="px-5 py-4 font-medium">{{ $invoice->currency->format($invoice->total) }}</td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="rounded-2xl bg-stone-950 p-6 text-white shadow-sm">
            <div class="flex items-start justify-between"><div><p class="text-sm text-stone-400">Encaissements</p><h2 class="mt-1 text-xl font-semibold">6 derniers mois</h2></div><span class="rounded-full bg-white/10 px-3 py-1 text-xs text-stone-300">{{ $dashboardCurrency->symbol() }}</span></div>
            <div class="mt-8 flex h-52 items-end gap-3">
                @foreach ($chart as $month)
                    <div class="flex h-full flex-1 flex-col justify-end gap-2"><div class="group relative flex flex-1 items-end"><div class="w-full rounded-t-lg bg-lime-300 transition hover:bg-lime-200" style="height: {{ max(5, ($month['amount'] / $chartMaximum) * 100) }}%" title="{{ $dashboardCurrency->format($month['amount']) }}"></div></div><span class="text-center text-[11px] uppercase text-stone-500">{{ $month['label'] }}</span></div>
                @endforeach
            </div>
            <a href="{{ route('payments.index') }}" class="mt-7 flex items-center justify-between rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-medium transition hover:bg-white/10"><span>Gérer les paiements</span><span>→</span></a>
        </div>
    </section>
@endsection
