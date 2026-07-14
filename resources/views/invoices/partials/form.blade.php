@php
    $isEditing = isset($invoice);
    $initialItems = old('items', $isEditing
        ? $invoice->items->map(fn ($item) => ['description' => $item->description, 'quantity' => (float) $item->quantity, 'unit_price' => (float) $item->unit_price])->values()->all()
        : [['description' => '', 'quantity' => 1, 'unit_price' => 0]]);
    $initialTaxRate = (float) old('tax_rate', $isEditing ? $invoice->tax_rate : $settings->default_tax_rate);
    $initialCurrency = old('currency', $isEditing ? $invoice->currency->value : $settings->currency->value);
    $initialExchangeRate = (float) old('exchange_rate_to_xof', $isEditing ? $invoice->exchange_rate_to_xof : $currencyRates[$initialCurrency]);
@endphp

<form method="POST" action="{{ $isEditing ? route('invoices.update', $invoice) : route('invoices.store') }}" x-data="{
    items: @js($initialItems),
    taxRate: @js($initialTaxRate),
    currency: @js($initialCurrency),
    exchangeRate: @js($initialExchangeRate),
    currencyRates: @js($currencyRates),
    subtotal() { return this.items.reduce((total, item) => total + (Number(item.quantity) || 0) * (Number(item.unit_price) || 0), 0) },
    money(value) {
        const decimals = this.currency === 'XOF' ? 0 : 2;
        const amount = new Intl.NumberFormat('fr-FR', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }).format(value);
        const symbols = { XOF: 'FCFA', EUR: '€', USD: '$' };
        return this.currency === 'USD' ? `${symbols[this.currency]}${amount}` : `${amount} ${symbols[this.currency]}`;
    },
    moneyXof(value) {
        return `${new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(value)} FCFA`;
    }
}" class="grid gap-6 2xl:grid-cols-[1fr_22rem]">
    @csrf
    @if ($isEditing) @method('PUT') @endif

    <div class="space-y-6">
        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5"><h2 class="text-lg font-semibold">Informations de la facture</h2><p class="mt-1 text-xs text-stone-500">Le numéro peut être modifié pour enregistrer vos anciennes factures dans le bon ordre.</p></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="text-sm font-medium">Numéro de facture <span class="text-rose-500">*</span><input name="number" value="{{ old('number', $suggestedNumber) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 uppercase" placeholder="FAC-2026-0006" required>@error('number')<small class="mt-1 block text-rose-600">{{ $message }}</small>@else<small class="mt-1 block text-stone-400">Exemple : FAC-2026-0006 pour votre facture n° 6.</small>@enderror</label>
                <x-select-field name="currency" label="Devise" required x-model="currency" x-on:change="exchangeRate = currencyRates[currency]">
                    @foreach ($currencies as $currency)
                        <option value="{{ $currency->value }}">{{ $currency->label() }}</option>
                    @endforeach
                </x-select-field>
                <label class="text-sm font-medium">Taux vers FCFA <span class="text-rose-500">*</span><input type="number" name="exchange_rate_to_xof" x-model.number="exchangeRate" min="0.00000001" step="0.00000001" :readonly="currency !== 'USD'" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3 read-only:bg-stone-100 read-only:text-stone-500" required><small class="mt-1 block text-stone-400" x-text="currency === 'USD' ? 'Saisissez le taux du jour ou celui appliqué par votre banque.' : (currency === 'EUR' ? 'Conversion appliquée : 1 € = 650 FCFA.' : '1 FCFA = 1 FCFA.')"></small>@error('exchange_rate_to_xof')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
                <x-select-field name="client_id" label="Client" required>
                    <option value="">Sélectionner un client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" @selected((int) old('client_id', $invoice->client_id ?? 0) === $client->id)>{{ $client->name }}</option>
                    @endforeach
                </x-select-field>
                <x-select-field name="status" label="Statut" help="Payée et en retard sont calculés automatiquement.">
                    @foreach ([\App\InvoiceStatus::Draft, \App\InvoiceStatus::Pending] as $status)
                        <option value="{{ $status->value }}" @selected(old('status', isset($invoice) && $invoice->status === \App\InvoiceStatus::Draft ? \App\InvoiceStatus::Draft->value : \App\InvoiceStatus::Pending->value) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-select-field>
                <label class="text-sm font-medium">Date d’émission<input type="date" name="issue_date" value="{{ old('issue_date', isset($invoice) ? $invoice->issue_date->format('Y-m-d') : now()->format('Y-m-d')) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required>@error('issue_date')<small class="mt-1 block text-rose-600">{{ $message }}</small>@enderror</label>
                <label class="text-sm font-medium">Date d’échéance<input type="date" name="due_date" value="{{ old('due_date', isset($invoice) ? $invoice->due_date->format('Y-m-d') : now()->addDays($settings->payment_terms_days)->format('Y-m-d')) }}" class="mt-2 w-full rounded-xl border border-stone-200 px-4 py-3" required>@error('due_date')<small class="mt-1 block text-rose-600">{{ $message }}</small>@else<small class="mt-1 block text-stone-400">Date limite de paiement. Après cette date, la facture impayée passe en retard.</small>@enderror</label>
            </div>
        </section>

        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between gap-4"><div><h2 class="text-lg font-semibold">Prestations</h2><p class="mt-1 text-xs text-stone-500">Ajoutez au moins une ligne à la facture.</p></div><button type="button" @click="items.push({ description: '', quantity: 1, unit_price: 0 })" class="rounded-lg bg-stone-100 px-3 py-2 text-sm font-semibold">+ Ajouter</button></div>
            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid gap-3 rounded-xl border border-stone-100 bg-stone-50 p-3 sm:grid-cols-[1fr_7rem_10rem_2.5rem]">
                        <label class="text-xs font-medium text-stone-500">Description<input type="text" x-model="item.description" :name="`items[${index}][description]`" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm" required></label>
                        <label class="text-xs font-medium text-stone-500">Quantité<input type="number" min="0.01" step="0.01" x-model.number="item.quantity" :name="`items[${index}][quantity]`" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm" required></label>
                        <label class="text-xs font-medium text-stone-500">Prix unitaire<input type="number" min="0" step="1" x-model.number="item.unit_price" :name="`items[${index}][unit_price]`" class="mt-1 w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm" required></label>
                        <button type="button" @click="items.length > 1 && items.splice(index, 1)" class="mt-5 grid size-10 place-items-center rounded-lg text-stone-400 hover:bg-rose-50 hover:text-rose-600" aria-label="Supprimer la ligne">×</button>
                    </div>
                </template>
            </div>
            @error('items')<small class="mt-2 block text-rose-600">{{ $message }}</small>@enderror
        </section>

        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Notes et conditions</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2"><label class="text-sm font-medium">Note au client<textarea name="notes" class="mt-2 min-h-28 w-full rounded-xl border border-stone-200 px-4 py-3" placeholder="Merci pour votre confiance…">{{ old('notes', $invoice->notes ?? '') }}</textarea></label><label class="text-sm font-medium">Conditions de paiement<textarea name="payment_terms" class="mt-2 min-h-28 w-full rounded-xl border border-stone-200 px-4 py-3">{{ old('payment_terms', $invoice->payment_terms ?? $settings->payment_terms) }}</textarea></label></div>
        </section>
    </div>

    <aside class="h-fit rounded-2xl bg-stone-950 p-6 text-white shadow-sm 2xl:sticky 2xl:top-28">
        <h2 class="text-lg font-semibold">Récapitulatif</h2>
        <label class="mt-6 block text-sm text-stone-400">TVA (%)<input type="number" name="tax_rate" x-model.number="taxRate" min="0" max="100" step="0.01" class="mt-2 w-full rounded-xl border border-stone-700 bg-stone-900 px-4 py-3 text-white" required></label>
        <dl class="mt-6 space-y-4 text-sm"><div class="flex justify-between text-stone-400"><dt>Sous-total</dt><dd x-text="money(subtotal())"></dd></div><div class="flex justify-between text-stone-400"><dt>TVA</dt><dd x-text="money(subtotal() * taxRate / 100)"></dd></div><div class="flex justify-between border-t border-stone-700 pt-4 text-lg font-semibold"><dt>Total</dt><dd x-text="money(subtotal() * (1 + taxRate / 100))"></dd></div><div x-show="currency !== 'XOF'" class="flex justify-between rounded-lg bg-white/5 px-3 py-2 text-xs text-stone-400"><dt>Équivalent indicatif</dt><dd x-text="moneyXof(subtotal() * (1 + taxRate / 100) * exchangeRate)"></dd></div></dl>
        <button class="mt-7 w-full rounded-xl bg-lime-300 px-4 py-3 text-sm font-semibold text-stone-950">{{ $isEditing ? 'Mettre à jour la facture' : 'Créer la facture' }}</button>
        <a href="{{ route('invoices.index') }}" class="mt-2 block w-full rounded-xl border border-stone-700 px-4 py-3 text-center text-sm font-semibold">Annuler</a>
    </aside>
</form>
