@extends('layouts.dashboard')

@section('title', 'Paramètres')
@section('page-label', 'Paramètres')

@section('content')
    <x-page-header title="Paramètres" description="Configurez les informations légales, bancaires et les valeurs par défaut de vos factures." />

    <form id="exchange-rate-refresh-form" method="POST" action="{{ route('settings.exchange-rate.refresh') }}" class="hidden">
        @csrf
    </form>

    <form method="POST" action="{{ route('settings.update') }}" class="grid gap-6 2xl:grid-cols-[15rem_1fr]">
        @csrf @method('PUT')
        <nav class="flex gap-2 overflow-x-auto 2xl:flex-col" aria-label="Sections des paramètres">
            @foreach ([['Entreprise', 'company'], ['Banque', 'bank'], ['Facturation', 'billing'], ['Conditions', 'terms']] as $link)
                <a href="#{{ $link[1] }}" class="shrink-0 rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm font-medium shadow-sm hover:bg-stone-50">{{ $link[0] }}</a>
            @endforeach
        </nav>

        <div class="space-y-6">
            <section id="company" class="scroll-mt-28 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm"><div class="mb-6"><h2 class="text-lg font-semibold">Informations de l’entreprise</h2><p class="mt-1 text-sm text-stone-500">Ces données apparaissent sur vos factures.</p></div><div class="grid gap-5 sm:grid-cols-2">
                <label class="text-sm font-medium sm:col-span-2">Nom de l’entreprise<input name="company_name" value="{{ old('company_name', $settings->company_name) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required>@error('company_name')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
                <label class="text-sm font-medium">E-mail<input type="email" name="email" value="{{ old('email', $settings->email) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label><label class="text-sm font-medium">Téléphone<input name="phone" value="{{ old('phone', $settings->phone) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label>
                <label class="text-sm font-medium">Numéro IFU<input name="tax_number" value="{{ old('tax_number', $settings->tax_number) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label><label class="text-sm font-medium">Adresse<input name="address" value="{{ old('address', $settings->address) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label>
                <label class="text-sm font-medium">Ville<input name="city" value="{{ old('city', $settings->city) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label><label class="text-sm font-medium">Pays<input name="country" value="{{ old('country', $settings->country) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required></label>
            </div></section>

            <section id="bank" class="scroll-mt-28 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm"><div class="mb-6"><h2 class="text-lg font-semibold">Coordonnées bancaires</h2><p class="mt-1 text-sm text-stone-500">Affichées en pied de facture pour faciliter le paiement.</p></div><div class="grid gap-5 sm:grid-cols-2"><label class="text-sm font-medium">Banque<input name="bank_name" value="{{ old('bank_name', $settings->bank_name) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label><label class="text-sm font-medium">Code SWIFT<input name="bank_swift" value="{{ old('bank_swift', $settings->bank_swift) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label><label class="text-sm font-medium sm:col-span-2">IBAN / Numéro de compte<input name="bank_account" value="{{ old('bank_account', $settings->bank_account) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3"></label></div></section>

            <section id="billing" class="scroll-mt-28 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <div class="mb-6"><h2 class="text-lg font-semibold">Facturation</h2><p class="mt-1 text-sm text-stone-500">Numérotation, devise, conversion et fiscalité par défaut.</p></div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <x-select-field name="currency" label="Devise principale" help="Utilisée pour convertir et afficher les totaux du dashboard.">
                        @foreach (\App\Currency::cases() as $currency)
                            <option value="{{ $currency->value }}" @selected(old('currency', $settings->currency->value) === $currency->value)>{{ $currency->label() }}</option>
                        @endforeach
                    </x-select-field>
                    <div class="text-sm font-medium">
                        <div class="flex items-center justify-between gap-3"><span>Taux USD vers FCFA</span><span class="rounded-full px-2 py-1 text-[10px] font-semibold {{ $rateIsCurrent ? 'bg-lime-100 text-lime-800' : 'bg-orange-100 text-orange-800' }}">{{ $rateIsCurrent ? 'BCEAO à jour' : 'Dernier taux connu' }}</span></div>
                        <div class="mt-2 rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-base font-semibold">1 $ = {{ number_format((float) $settings->usd_exchange_rate_to_xof, 4, ',', ' ') }} FCFA</div>
                        <small class="mt-1 block text-stone-400">Actualisation automatique toutes les six heures.</small>
                        @if ($settings->usd_exchange_rate_updated_at)<small class="mt-1 block text-stone-400">Dernière mise à jour : {{ $settings->usd_exchange_rate_updated_at->translatedFormat('d M Y à H:i') }}</small>@endif
                        <button type="submit" form="exchange-rate-refresh-form" class="mt-2 text-xs font-semibold underline decoration-stone-300 underline-offset-4">Actualiser maintenant</button>
                    </div>
                    <label class="text-sm font-medium">Préfixe<input name="invoice_prefix" value="{{ old('invoice_prefix', $settings->invoice_prefix) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required></label>
                    <label class="text-sm font-medium">Prochain numéro<input type="number" name="next_invoice_number" value="{{ old('next_invoice_number', $settings->next_invoice_number) }}" min="1" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required></label>
                    <label class="text-sm font-medium">TVA par défaut (%)<input type="number" name="default_tax_rate" value="{{ old('default_tax_rate', $settings->default_tax_rate) }}" min="0" max="100" step="0.01" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required></label>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl bg-stone-100 p-4"><p class="text-xs uppercase tracking-wider text-stone-500">Prochaine facture</p><strong class="mt-1 block">{{ mb_strtoupper($settings->invoice_prefix) }}-{{ now()->year }}-{{ str_pad($settings->next_invoice_number, 4, '0', STR_PAD_LEFT) }}</strong></div>
                    <div class="rounded-xl bg-lime-50 p-4"><p class="text-xs uppercase tracking-wider text-stone-500">Conversion euro</p><strong class="mt-1 block">1 € = 650 FCFA</strong></div>
                </div>
            </section>

            <section id="terms" class="scroll-mt-28 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm"><div class="mb-6"><h2 class="text-lg font-semibold">Conditions de paiement</h2><p class="mt-1 text-sm text-stone-500">Utilisées pour calculer l’échéance et informer vos clients.</p></div><label class="block max-w-xs text-sm font-medium">Délai par défaut (jours)<input type="number" name="payment_terms_days" value="{{ old('payment_terms_days', $settings->payment_terms_days) }}" min="0" max="365" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required></label><label class="mt-5 block text-sm font-medium">Mention par défaut<textarea name="payment_terms" class="mt-2 min-h-28 w-full rounded-xl border border-stone-200 px-4 py-3">{{ old('payment_terms', $settings->payment_terms) }}</textarea></label></section>

            <div class="sticky bottom-4 flex justify-end rounded-2xl border border-stone-200 bg-white/90 p-4 shadow-lg backdrop-blur"><button class="rounded-xl bg-stone-950 px-6 py-3 text-sm font-semibold text-white">Enregistrer les paramètres</button></div>
        </div>
    </form>
@endsection
