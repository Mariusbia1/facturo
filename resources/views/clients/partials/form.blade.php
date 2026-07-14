@php($isEditing = isset($client))

<form method="POST" action="{{ $isEditing ? route('clients.update', $client) : route('clients.store') }}" class="max-w-4xl rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($isEditing) @method('PUT') @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-medium sm:col-span-2">Nom ou raison sociale <span class="text-rose-500">*</span><input name="name" value="{{ old('name', $client->name ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="Ex. Nova Studio" required>@error('name')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
        <label class="text-sm font-medium">Nom du contact<input name="contact_name" value="{{ old('contact_name', $client->contact_name ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="Nom complet">@error('contact_name')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
        <label class="text-sm font-medium">Numéro IFU<input name="tax_number" value="{{ old('tax_number', $client->tax_number ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="Identifiant fiscal"></label>
        <label class="text-sm font-medium">Adresse e-mail<input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="contact@entreprise.com">@error('email')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
        <label class="text-sm font-medium">Téléphone<input name="phone" value="{{ old('phone', $client->phone ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="+229 01 00 00 00 00"></label>
        <label class="text-sm font-medium sm:col-span-2">Adresse<input name="address" value="{{ old('address', $client->address ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="Adresse complète"></label>
        <label class="text-sm font-medium">Ville<input name="city" value="{{ old('city', $client->city ?? '') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" placeholder="Cotonou"></label>
        <label class="text-sm font-medium">Pays<input name="country" value="{{ old('country', $client->country ?? 'Bénin') }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 outline-none focus:border-stone-500" required></label>
    </div>
    <div class="mt-7 flex flex-wrap gap-3 border-t border-stone-100 pt-5">
        <button class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">{{ $isEditing ? 'Enregistrer les modifications' : 'Enregistrer le client' }}</button>
        <a href="{{ route('clients.index') }}" class="rounded-xl border border-stone-200 px-5 py-3 text-sm font-semibold">Annuler</a>
    </div>
</form>

@if ($isEditing)
    <form method="POST" action="{{ route('clients.destroy', $client) }}" class="mt-4 max-w-4xl text-right" onsubmit="return confirm('Supprimer définitivement ce client ?')">
        @csrf @method('DELETE')
        <button class="text-sm font-medium text-rose-600 hover:underline">Supprimer le client</button>
    </form>
@endif
