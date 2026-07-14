@extends('layouts.app')

@section('title', 'Informations générales')

@section('content')
    <x-settings-page title="Informations générales" description="Configurez les informations de votre entreprise affichées sur les factures.">
        <form class="grid max-w-3xl gap-5 sm:grid-cols-2" onsubmit="return false">
            <label class="text-sm font-medium sm:col-span-2">Nom de l’entreprise<input value="Koffi Studio" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <label class="text-sm font-medium">Adresse e-mail<input type="email" value="contact@koffistudio.bj" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <label class="text-sm font-medium">Téléphone<input value="+229 01 97 00 00 00" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <label class="text-sm font-medium sm:col-span-2">Adresse<input value="Haie Vive, Cotonou, Bénin" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            <div class="sm:col-span-2"><button class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Enregistrer</button></div>
        </form>
    </x-settings-page>
@endsection
