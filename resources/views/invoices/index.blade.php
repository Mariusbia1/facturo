@extends('layouts.dashboard')

@section('title', 'Factures')
@section('page-label', 'Factures')

@section('content')
    <x-page-header title="Factures" description="Créez, suivez et encaissez toutes vos factures depuis un seul endroit.">
        <x-slot:actions><a href="{{ route('invoices.create') }}" class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">+ Nouvelle facture</a></x-slot:actions>
    </x-page-header>

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('invoices.index', request()->only('search')) }}" class="rounded-full border px-4 py-2 text-sm font-medium {{ request('status') ? 'border-stone-200 bg-white' : 'border-stone-950 bg-stone-950 text-white' }}">Toutes</a>
        @foreach (\App\InvoiceStatus::cases() as $status)
            <a href="{{ route('invoices.index', array_filter(['status' => $status->value, 'search' => request('search')])) }}" class="rounded-full border px-4 py-2 text-sm font-medium {{ request('status') === $status->value ? 'border-stone-950 bg-stone-950 text-white' : 'border-stone-200 bg-white' }}">{{ $status->label() }}</a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <form method="GET" class="flex flex-col gap-3 border-b border-stone-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="flex w-full gap-2 sm:max-w-md"><input type="search" name="search" value="{{ request('search') }}" placeholder="Numéro ou client…" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm outline-none focus:border-stone-500"><button class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold">Rechercher</button></div>
            <span class="text-sm text-stone-500">{{ $invoices->total() }} {{ str('facture')->plural($invoices->total()) }}</span>
        </form>

        @if ($invoices->isEmpty())
            <div class="px-6 py-16 text-center"><div class="mx-auto grid size-12 place-items-center rounded-2xl bg-orange-100">▤</div><h2 class="mt-4 font-semibold">Aucune facture trouvée</h2><p class="mt-1 text-sm text-stone-500">Créez une facture ou modifiez vos critères de recherche.</p></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500"><tr><th class="px-5 py-3">Numéro</th><th class="px-5 py-3">Client</th><th class="px-5 py-3">Émission</th><th class="px-5 py-3">Échéance</th><th class="px-5 py-3">Montant</th><th class="px-5 py-3">Statut</th><th class="px-5 py-3"></th></tr></thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($invoices as $invoice)
                            <tr class="transition hover:bg-stone-50"><td class="px-5 py-4 font-semibold">{{ $invoice->number }}</td><td class="px-5 py-4">{{ $invoice->client->name }}</td><td class="px-5 py-4 text-stone-500">{{ $invoice->issue_date->translatedFormat('d M Y') }}</td><td class="px-5 py-4 text-stone-500">{{ $invoice->due_date->translatedFormat('d M Y') }}</td><td class="px-5 py-4 font-medium">{{ $invoice->currency->format($invoice->total) }}</td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span></td><td class="px-5 py-4 text-right"><a href="{{ route('invoices.show', $invoice) }}" class="rounded-lg border border-stone-200 px-3 py-2 text-xs font-semibold hover:bg-stone-100">Ouvrir</a></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-stone-100 px-5 py-4">{{ $invoices->links() }}</div>
        @endif
    </div>
@endsection
