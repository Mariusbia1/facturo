@extends('layouts.app')

@section('title', 'Aperçu de la facture')

@section('content')
    <x-page-header title="Aperçu de la facture" description="Vérifiez les informations avant l’envoi au client.">
        <x-slot:actions><a href="{{ route('invoices.pdf') }}" class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Voir le PDF</a><a href="{{ route('invoices.index') }}" class="rounded-xl border border-stone-300 bg-white px-5 py-3 text-sm font-semibold">Retour</a></x-slot:actions>
    </x-page-header>
    <div class="rounded-2xl bg-stone-300 p-3 sm:p-8">@include('invoices.partials.document')</div>
@endsection
