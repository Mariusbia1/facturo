@extends('layouts.app')

@section('title', 'Devise')

@section('content')
    <x-settings-page title="Devise" description="Choisissez la devise utilisée par défaut sur les factures.">
        <form class="max-w-2xl" onsubmit="return false">
            <x-select-field label="Devise principale">
                <option>Franc CFA (FCFA)</option>
                <option>Euro (EUR)</option>
                <option>Dollar américain (USD)</option>
            </x-select-field>
            <x-select-field label="Position du symbole" container-class="mt-5">
                <option>Après le montant — 25 000 FCFA</option>
                <option>Avant le montant — FCFA 25 000</option>
            </x-select-field>
            <button class="mt-6 rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Enregistrer</button>
        </form>
    </x-settings-page>
@endsection
