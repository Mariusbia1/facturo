@extends('layouts.app')

@section('title', 'GIFU')

@section('content')
    <x-settings-page title="GIFU" description="Renseignez votre identifiant fiscal pour l’afficher sur vos documents.">
        <form class="max-w-2xl" onsubmit="return false">
            <label class="text-sm font-medium">Numéro IFU<input value="3202412345678" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <p class="mt-3 text-sm leading-6 text-stone-500">Le numéro IFU sera affiché dans l’en-tête de toutes les prochaines factures.</p>
            <button class="mt-6 rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Enregistrer</button>
        </form>
    </x-settings-page>
@endsection
