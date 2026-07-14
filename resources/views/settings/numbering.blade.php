@extends('layouts.app')

@section('title', 'Numérotation')

@section('content')
    <x-settings-page title="Numérotation" description="Définissez le format automatique des numéros de facture.">
        <form class="max-w-2xl" onsubmit="return false">
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="text-sm font-medium">Préfixe<input value="FAC" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
                <label class="text-sm font-medium">Prochain numéro<input type="number" value="25" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            </div>
            <div class="mt-5 rounded-xl bg-stone-100 p-4"><p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Aperçu</p><strong class="mt-2 block text-lg">FAC-2026-025</strong></div>
            <button class="mt-6 rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Enregistrer</button>
        </form>
    </x-settings-page>
@endsection
