<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Facturo') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-950 font-sans text-stone-950 antialiased">
        <main class="grid min-h-screen lg:grid-cols-[1.05fr_.95fr]">
            <section class="hidden flex-col justify-between overflow-hidden p-12 text-white lg:flex">
                <a href="/" class="flex items-center gap-3"><span class="grid size-12 place-items-center rounded-2xl bg-lime-300 text-xl font-black text-stone-950">F</span><span class="text-xl font-bold">Facturo</span></a>
                <div class="max-w-xl"><p class="text-xs font-semibold uppercase tracking-[.24em] text-lime-300">Facturation simple et moderne</p><h1 class="mt-6 text-5xl font-bold leading-tight tracking-tight">Gardez le contrôle sur votre activité.</h1><p class="mt-6 max-w-lg text-lg leading-8 text-stone-400">Clients, factures, paiements et indicateurs réunis dans un espace clair, rapide et professionnel.</p><div class="mt-10 flex gap-3"><span class="rounded-full border border-white/10 px-4 py-2 text-sm text-stone-300">Suivi en temps réel</span><span class="rounded-full border border-white/10 px-4 py-2 text-sm text-stone-300">PDF prêt à envoyer</span></div></div>
                <p class="text-xs text-stone-600">© {{ now()->year }} Facturo</p>
            </section>
            <section class="flex items-center justify-center bg-stone-100 px-5 py-10 sm:px-10 lg:rounded-l-[2.5rem]">
                <div class="w-full max-w-md"><div class="mb-8 flex items-center gap-3 lg:hidden"><span class="grid size-11 place-items-center rounded-2xl bg-lime-300 text-lg font-black">F</span><strong class="text-xl">Facturo</strong></div><div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-xl shadow-stone-950/5 sm:p-8">{{ $slot }}</div></div>
            </section>
        </main>
    </body>
</html>
