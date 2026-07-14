@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <x-page-header title="Profil" description="Gérez vos informations personnelles et les accès à votre compte." />

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <form class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm" onsubmit="return false">
            <h2 class="text-lg font-semibold">Informations personnelles</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <label class="text-sm font-medium">Prénom<input value="Alex" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
                <label class="text-sm font-medium">Nom<input value="Koffi" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
                <label class="text-sm font-medium sm:col-span-2">Adresse e-mail<input type="email" value="alex@koffistudio.bj" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500"></label>
            </div>
            <button class="mt-6 rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Mettre à jour le profil</button>
        </form>

        <aside class="h-fit rounded-2xl bg-stone-950 p-6 text-white shadow-sm">
            <span class="grid size-16 place-items-center rounded-full bg-orange-200 text-xl font-semibold text-stone-950">AK</span>
            <strong class="mt-5 block text-xl">Alex Koffi</strong>
            <p class="mt-1 text-sm text-stone-400">Administrateur</p>
            <div class="mt-6 border-t border-stone-800 pt-5"><p class="text-sm text-stone-400">Compte actif depuis</p><p class="mt-1 font-medium">Janvier 2026</p></div>
        </aside>
    </div>
@endsection
