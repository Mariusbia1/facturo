<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0c0a09">
        <title>@yield('title', 'Tableau de bord') · {{ config('app.name', 'Facturo') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-100 font-sans text-stone-950 antialiased" x-data="{ sidebarOpen: false }">
        @php
            $navigation = [
                ['label' => 'Tableau de bord', 'route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => '◫'],
                ['label' => 'Clients', 'route' => 'clients.index', 'pattern' => 'clients.*', 'icon' => '◉'],
                ['label' => 'Factures', 'route' => 'invoices.index', 'pattern' => 'invoices.*', 'icon' => '▤'],
                ['label' => 'Paiements', 'route' => 'payments.index', 'pattern' => 'payments.*', 'icon' => '↗'],
                ['label' => 'Paramètres', 'route' => 'settings.index', 'pattern' => 'settings.*', 'icon' => '⚙'],
            ];
        @endphp

        <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-stone-950/60 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-stone-950 px-4 py-5 text-white transition-transform duration-300 lg:translate-x-0">
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-2xl bg-lime-300 text-lg font-black text-stone-950 shadow-[0_0_30px_rgba(190,242,100,.2)]">F</span>
                    <span><strong class="block text-lg leading-tight">Facturo</strong><small class="text-xs text-stone-500">Gestion financière</small></span>
                </a>
                <button type="button" class="rounded-lg p-2 text-stone-400 hover:bg-white/10 lg:hidden" @click="sidebarOpen = false" aria-label="Fermer le menu">✕</button>
            </div>

            <div class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs font-medium uppercase tracking-[.18em] text-stone-500">Espace de travail</p>
                <p class="mt-2 truncate text-sm font-semibold">{{ auth()->user()->companySetting?->company_name ?? auth()->user()->name }}</p>
            </div>

            <nav class="mt-6 flex-1 space-y-1" aria-label="Navigation principale">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" @click="sidebarOpen = false" @class([
                        'group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                        'bg-lime-300 text-stone-950 shadow-sm' => request()->routeIs($item['pattern']),
                        'text-stone-400 hover:bg-white/5 hover:text-white' => ! request()->routeIs($item['pattern']),
                    ])>
                        <span class="grid size-8 place-items-center rounded-lg {{ request()->routeIs($item['pattern']) ? 'bg-stone-950/10' : 'bg-white/5 group-hover:bg-white/10' }}">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 pt-4">
                <a href="{{ route('profile.edit') }}" class="mb-2 flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/5">
                    <span class="grid size-10 place-items-center rounded-xl bg-orange-200 font-bold text-stone-950">{{ str(auth()->user()->name)->explode(' ')->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->join('') }}</span>
                    <span class="min-w-0 flex-1"><strong class="block truncate text-sm">{{ auth()->user()->name }}</strong><small class="block truncate text-xs text-stone-500">{{ auth()->user()->email }}</small></span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-left text-sm text-stone-500 transition hover:bg-white/5 hover:text-white">Se déconnecter</button>
                </form>
            </div>
        </aside>

        <div class="min-h-screen lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-stone-200/80 bg-stone-100/90 backdrop-blur-xl">
                <div class="flex h-18 items-center justify-between px-4 sm:px-7 lg:px-10">
                    <div class="flex items-center gap-3">
                        <button type="button" class="grid size-10 place-items-center rounded-xl border border-stone-200 bg-white shadow-sm lg:hidden" @click="sidebarOpen = true" aria-label="Ouvrir le menu">☰</button>
                        <div><p class="text-xs font-medium uppercase tracking-[.16em] text-stone-400">Facturo</p><p class="text-sm font-semibold">@yield('page-label', 'Vue générale')</p></div>
                    </div>
                    <a href="{{ route('invoices.create') }}" class="rounded-xl bg-stone-950 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-stone-800">+ <span class="hidden sm:inline">Nouvelle facture</span><span class="sm:hidden">Facture</span></a>
                </div>
            </header>

            <main class="mx-auto max-w-[1500px] px-4 py-7 sm:px-7 lg:px-10 lg:py-9">
                @if (session('success'))
                    <div class="mb-6 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"><span>{{ session('success') }}</span><span>✓</span></div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">Certaines informations sont incorrectes. Vérifiez les champs signalés.</div>
                @endif
                @yield('content')
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
