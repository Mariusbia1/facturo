@extends('layouts.dashboard')

@section('title', 'Clients')
@section('page-label', 'Clients')

@section('content')
    <x-page-header title="Clients" description="Centralisez les coordonnées et l’activité commerciale de vos clients.">
        <x-slot:actions><a href="{{ route('clients.create') }}" class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white shadow-sm">+ Ajouter un client</a></x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <form method="GET" class="flex flex-col gap-3 border-b border-stone-100 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex w-full gap-2 sm:max-w-md"><input type="search" name="search" value="{{ request('search') }}" placeholder="Nom, contact ou e-mail…" class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm outline-none focus:border-stone-500"><button class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold">Rechercher</button></div>
            <span class="text-sm text-stone-500">{{ $clients->total() }} {{ str('client')->plural($clients->total()) }}</span>
        </form>

        @if ($clients->isEmpty())
            <div class="px-6 py-16 text-center"><div class="mx-auto grid size-12 place-items-center rounded-2xl bg-lime-100">◉</div><h2 class="mt-4 font-semibold">Aucun client trouvé</h2><p class="mt-1 text-sm text-stone-500">Ajoutez un client pour pouvoir créer une facture.</p></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-stone-50 text-xs uppercase tracking-wider text-stone-500"><tr><th class="px-5 py-3">Client</th><th class="px-5 py-3">Contact</th><th class="px-5 py-3">Factures</th><th class="px-5 py-3">Total facturé</th><th class="px-5 py-3"></th></tr></thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($clients as $client)
                            <tr class="transition hover:bg-stone-50">
                                <td class="px-5 py-4"><div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-lime-100 text-xs font-bold">{{ str($client->name)->substr(0, 2)->upper() }}</span><div><strong class="block">{{ $client->name }}</strong><small class="text-stone-400">{{ $client->city ?: $client->country }}</small></div></div></td>
                                <td class="px-5 py-4"><span class="block">{{ $client->contact_name ?: '—' }}</span><small class="text-stone-400">{{ $client->email ?: $client->phone }}</small></td>
                                <td class="px-5 py-4">{{ $client->invoices_count }}</td>
                                <td class="px-5 py-4 font-medium">{{ $client->invoices_count > 0 ? $displayCurrency->format($client->converted_invoices_total) : '—' }}</td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('clients.edit', $client) }}" class="rounded-lg border border-stone-200 px-3 py-2 text-xs font-semibold hover:bg-stone-100">Modifier</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-stone-100 px-5 py-4">{{ $clients->links() }}</div>
        @endif
    </div>
@endsection
