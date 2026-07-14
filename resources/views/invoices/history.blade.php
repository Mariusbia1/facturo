@extends('layouts.app')

@section('title', 'Historique des factures')

@section('content')
    <x-page-header title="Historique" description="Consultez les actions et changements effectués sur vos factures." />
    <div class="max-w-3xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <ol class="relative ml-3 border-l border-stone-200">
            @foreach ([['Aujourd’hui, 10:24','FAC-2026-024 a été marquée comme payée','Paiement de 177 000 FCFA enregistré.'],['12 juil. 2026, 16:42','FAC-2026-024 envoyée à Nova Studio','E-mail envoyé à contact@novastudio.bj.'],['10 juil. 2026, 09:15','FAC-2026-024 créée','Facture créée par Alex Koffi.'],['6 juil. 2026, 14:08','FAC-2026-023 créée','Facture créée pour Kora Digital.']] as $event)
                <li class="relative mb-8 pl-7 last:mb-0"><span class="absolute -left-2 top-1 size-4 rounded-full border-4 border-white bg-lime-400"></span><time class="text-xs font-medium text-stone-400">{{ $event[0] }}</time><h2 class="mt-1 font-semibold">{{ $event[1] }}</h2><p class="mt-1 text-sm text-stone-500">{{ $event[2] }}</p></li>
            @endforeach
        </ol>
    </div>
@endsection
