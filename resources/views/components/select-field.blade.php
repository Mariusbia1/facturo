@props([
    'name' => null,
    'label',
    'help' => null,
    'required' => false,
    'dark' => false,
    'containerClass' => '',
])

<label class="{{ $containerClass }} block text-sm font-medium">
    <span class="block {{ $dark ? 'text-white' : 'text-stone-800' }}">
        {{ $label }}
        @if ($required)<span class="text-rose-500">*</span>@endif
    </span>

    <span class="relative mt-2 block">
        <select
            @if ($name) name="{{ $name }}" @endif
            @required($required)
            {{ $attributes->class([
                'peer w-full appearance-none rounded-xl border py-3 pr-11 pl-4 text-sm font-medium shadow-sm outline-none transition',
                'border-stone-700 bg-stone-900 text-white hover:border-stone-500 focus:border-lime-300 focus:ring-4 focus:ring-lime-300/15' => $dark,
                'border-stone-200 bg-white text-stone-900 hover:border-stone-300 focus:border-stone-950 focus:ring-4 focus:ring-lime-200/60' => ! $dark,
            ]) }}
        >
            {{ $slot }}
        </select>

        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 transition {{ $dark ? 'text-stone-500 peer-focus:text-lime-300' : 'text-stone-400 peer-focus:text-stone-950' }}" aria-hidden="true">
            <svg viewBox="0 0 20 20" fill="none" class="size-4" stroke="currentColor" stroke-width="1.8">
                <path d="m6.5 8 3.5 3.5L13.5 8" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
    </span>

    @if ($name)
        @error($name)
            <small class="mt-1.5 block {{ $dark ? 'text-rose-300' : 'text-rose-600' }}">{{ $message }}</small>
        @else
            @if ($help)<small class="mt-1.5 block leading-5 text-stone-400">{{ $help }}</small>@endif
        @enderror
    @elseif ($help)
        <small class="mt-1.5 block leading-5 text-stone-400">{{ $help }}</small>
    @endif
</label>
