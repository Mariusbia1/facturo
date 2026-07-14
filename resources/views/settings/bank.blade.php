@extends('layouts.app')

@section('title', 'Coordonnées bancaires')

@section('content')
    <x-settings-page title="Coordonnées bancaires" description="Ajoutez les informations nécessaires aux règlements par virement.">
        <form class="grid max-w-3xl gap-5 sm:grid-cols-2" onsubmit="return false">
            <label class="text-sm font-medium sm:col-span-2">Nom de la banque<input value="Banque Atlantique" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <label class="text-sm font-medium">Titulaire du compte<input value="Koffi Studio" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <label class="text-sm font-medium">Code SWIFT<input value="ATBJBJBJ" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <label class="text-sm font-medium sm:col-span-2">IBAN / Numéro de compte<input value="BJ66 01001 000000000000 00" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <div class="sm:col-span-2"><button class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Enregistrer</button></div>
        </form>
    </x-settings-page>
@endsection
