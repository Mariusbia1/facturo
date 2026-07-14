<x-guest-layout>
    <div class="mb-7"><p class="text-xs font-semibold uppercase tracking-[.18em] text-lime-700">Bienvenue</p><h1 class="mt-2 text-3xl font-bold tracking-tight">Connectez-vous</h1><p class="mt-2 text-sm text-stone-500">Accédez à votre espace de facturation.</p></div>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <label class="block text-sm font-medium">Adresse e-mail<input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500 focus:ring-0">@error('email')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
        <label class="block text-sm font-medium">Mot de passe<input id="password" type="password" name="password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500 focus:ring-0">@error('password')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
        <div class="flex items-center justify-between gap-4"><label class="flex items-center gap-2 text-sm text-stone-600"><input type="checkbox" name="remember" class="rounded border-stone-300 text-stone-950 focus:ring-lime-300">Se souvenir de moi</label>@if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="text-sm font-medium underline decoration-stone-300 underline-offset-4">Mot de passe oublié ?</a>@endif</div>
        <button class="w-full rounded-xl bg-stone-950 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-stone-800">Se connecter</button>
        @if (Route::has('register'))<p class="text-center text-sm text-stone-500">Nouveau sur Facturo ? <a href="{{ route('register') }}" class="font-semibold text-stone-950 underline underline-offset-4">Créer un compte</a></p>@endif
    </form>
</x-guest-layout>
