@extends('layouts.dashboard')

@section('title', $invoice->number)
@section('page-label', 'Factures')

@section('content')
    <x-page-header :title="$invoice->number" description="Aperçu, paiements et actions disponibles pour cette facture.">
        <x-slot:actions><a href="{{ route('invoices.download', $invoice) }}" class="rounded-xl bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white">Télécharger le PDF</a><a href="{{ route('invoices.print', $invoice) }}" target="_blank" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold">Imprimer</a><a href="{{ route('invoices.edit', $invoice) }}" class="rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold">Modifier</a></x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 2xl:grid-cols-[1fr_20rem]">
        <div class="overflow-hidden rounded-2xl bg-stone-300 p-3 sm:p-7">@include('invoices.partials.document')</div>
        <aside class="space-y-4">
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Statut</p><span class="mt-3 inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span><dl class="mt-5 space-y-3 text-sm"><div class="flex justify-between"><dt class="text-stone-500">Total</dt><dd class="font-semibold">{{ $invoice->currency->format($invoice->total) }}</dd></div><div class="flex justify-between"><dt class="text-stone-500">Payé</dt><dd>{{ $invoice->currency->format($invoice->paid_amount) }}</dd></div><div class="flex justify-between border-t border-stone-100 pt-3"><dt class="text-stone-500">Reste</dt><dd class="font-semibold text-rose-600">{{ $invoice->currency->format($invoice->balance()) }}</dd></div></dl>@if ($invoice->balance() > 0)<a href="{{ route('payments.index', ['invoice' => $invoice->id]) }}" class="mt-5 block rounded-xl bg-lime-300 px-4 py-3 text-center text-sm font-semibold">Enregistrer un paiement</a>@endif</div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"><h2 class="font-semibold">Paiements</h2>@forelse ($invoice->payments as $payment)<div class="mt-4 border-t border-stone-100 pt-4"><div class="flex justify-between text-sm"><span>{{ $payment->paid_at->translatedFormat('d M Y') }}</span><strong>{{ $invoice->currency->format($payment->amount) }}</strong></div><p class="mt-1 text-xs text-stone-400">{{ $payment->method }}</p></div>@empty<p class="mt-3 text-sm text-stone-500">Aucun paiement enregistré.</p>@endforelse</div>
            <form method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Supprimer définitivement cette facture ?')">@csrf @method('DELETE')<button class="w-full rounded-xl border border-rose-200 bg-white px-4 py-3 text-sm font-semibold text-rose-600">Supprimer la facture</button></form>
        </aside>
    </div>
@endsection
