@php
    $settings = [
        ['label' => 'Informations générales', 'route' => 'settings.general'],
        ['label' => 'Coordonnées bancaires', 'route' => 'settings.bank'],
        ['label' => 'GIFU', 'route' => 'settings.gifu'],
        ['label' => 'Devise', 'route' => 'settings.currency'],
        ['label' => 'Numérotation', 'route' => 'settings.numbering'],
        ['label' => 'Conditions de paiement', 'route' => 'settings.payment-terms'],
    ];
@endphp

<nav class="flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:overflow-visible" aria-label="Rubriques des paramètres">
    @foreach ($settings as $item)
        <a href="{{ route($item['route']) }}" @class([
            'shrink-0 rounded-xl px-4 py-3 text-sm font-medium transition',
            'bg-stone-950 text-white' => request()->routeIs($item['route']),
            'bg-white text-stone-600 hover:bg-stone-200' => ! request()->routeIs($item['route']),
        ])>{{ $item['label'] }}</a>
    @endforeach
</nav>
