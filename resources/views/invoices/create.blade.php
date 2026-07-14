@extends('layouts.dashboard')

@section('title', 'Nouvelle facture')
@section('page-label', 'Factures')

@section('content')
    <x-page-header title="Nouvelle facture" description="Complétez les informations, le montant sera calculé automatiquement." />
    @if ($clients->isEmpty())
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6"><h2 class="font-semibold text-amber-900">Ajoutez d’abord un client</h2><p class="mt-1 text-sm text-amber-800">Une facture doit être associée à un client.</p><a href="{{ route('clients.create') }}" class="mt-4 inline-block rounded-xl bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white">Ajouter un client</a></div>
    @else
        @include('invoices.partials.form')
    @endif
@endsection
