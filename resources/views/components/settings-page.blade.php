@props(['title', 'description'])

<x-page-header :title="$title" :description="$description" />

<div class="grid gap-6 lg:grid-cols-[16rem_1fr]">
    <x-settings-nav />

    <section {{ $attributes->class(['rounded-2xl border border-stone-200 bg-white p-6 shadow-sm']) }}>
        {{ $slot }}
    </section>
</div>
