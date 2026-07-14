@extends('layouts.app')

@section('title', 'Conditions de paiement')

@section('content')
    <x-settings-page title="Conditions de paiement" description="Définissez les délais et mentions proposés par défaut.">
        <form class="max-w-2xl" onsubmit="return false">
            <x-select-field label="Délai de paiement">
                <option>15 jours</option>
                <option>30 jours</option>
                <option>45 jours</option>
                <option>Paiement immédiat</option>
            </x-select-field>
            <label class="mt-5 block text-sm font-medium">Mention par défaut<textarea class="mt-2 min-h-32 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500">Paiement par virement bancaire au plus tard à la date d’échéance indiquée.</textarea></label>
            <button class="mt-6 rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Enregistrer</button>
        </form>
    </x-settings-page>
@endsection
