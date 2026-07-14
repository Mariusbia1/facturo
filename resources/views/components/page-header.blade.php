@props(['title', 'description' => null])

<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-lime-700">Générateur de factures</p>
        <h1 class="text-3xl font-bold tracking-tight text-stone-950 sm:text-4xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-500">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="flex shrink-0 flex-wrap gap-2">{{ $actions }}</div>
    @endif
</div>
