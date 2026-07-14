<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>{{ $invoice->number }}</title>
        <style>
            @page { margin: 32px; }
            * { box-sizing: border-box; }
            body { margin: 0; color: #1c1917; font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.5; }
            .header { width: 100%; padding-bottom: 24px; border-bottom: 2px solid #1c1917; }
            .header td { width: 50%; vertical-align: top; }
            .right { text-align: right; }
            .company { margin: 0 0 5px; font-size: 17px; text-transform: uppercase; }
            .muted { color: #78716c; }
            .eyebrow { margin: 0; color: #a8a29e; font-size: 9px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
            .invoice-number { margin: 5px 0 8px; font-size: 25px; }
            .recipient { width: 100%; margin: 26px 0; }
            .recipient td { width: 50%; vertical-align: top; }
            .recipient-name { margin: 5px 0 2px; font-size: 14px; }
            .badge { display: inline-block; margin-top: 6px; padding: 5px 10px; border-radius: 12px; background: #ecfccb; color: #3f6212; font-size: 9px; font-weight: bold; }
            .items { width: 100%; table-layout: fixed; border-collapse: collapse; }
            .items thead { display: table-header-group; }
            .items tr { page-break-inside: avoid; }
            .items th { padding: 10px; background: #1c1917; color: white; font-size: 9px; text-align: left; text-transform: uppercase; }
            .items td { padding: 12px 10px; border-bottom: 1px solid #e7e5e4; overflow-wrap: break-word; word-wrap: break-word; }
            .items .description { width: 59%; }
            .items .quantity { width: 9%; text-align: center; }
            .items .unit-price { width: 16%; }
            .items .line-total { width: 16%; }
            .items .number { text-align: right; white-space: nowrap; }
            .totals { width: 42%; margin: 20px 0 0 auto; border-collapse: collapse; page-break-inside: avoid; }
            .totals td { padding: 5px 0; }
            .totals .amount { text-align: right; white-space: nowrap; }
            .totals .grand-total td { padding-top: 9px; border-top: 2px solid #1c1917; font-size: 14px; font-weight: bold; }
            .note { margin-top: 24px; color: #57534e; page-break-inside: avoid; }
            .terms { margin-top: 28px; padding: 14px; border-radius: 7px; background: #f5f5f4; color: #57534e; font-size: 9px; page-break-inside: avoid; }
            .terms strong { color: #1c1917; }
        </style>
    </head>
    <body>
        <table class="header">
            <tr>
                <td>
                    <h2 class="company">{{ $settings?->company_name ?? auth()->user()->name }}</h2>
                    <div class="muted">
                        {{ $settings?->address }}
                        @if ($settings?->city)<br>{{ $settings->city }}, {{ $settings->country }}@endif
                        @if ($settings?->email)<br>{{ $settings->email }}@endif
                        @if ($settings?->phone)<br>{{ $settings->phone }}@endif
                        @if ($settings?->tax_number)<br>IFU : {{ $settings->tax_number }}@endif
                    </div>
                </td>
                <td class="right">
                    <p class="eyebrow">Facture</p>
                    <h1 class="invoice-number">{{ $invoice->number }}</h1>
                    <div class="muted">Émise le {{ $invoice->issue_date->translatedFormat('d F Y') }}<br>Échéance le {{ $invoice->due_date->translatedFormat('d F Y') }}</div>
                </td>
            </tr>
        </table>

        <table class="recipient">
            <tr>
                <td>
                    <p class="eyebrow">Facturé à</p>
                    <h3 class="recipient-name">{{ $invoice->client->name }}</h3>
                    <div class="muted">
                        {{ $invoice->client->contact_name }}
                        @if ($invoice->client->address)<br>{{ $invoice->client->address }}@endif
                        @if ($invoice->client->city)<br>{{ $invoice->client->city }}, {{ $invoice->client->country }}@endif
                        @if ($invoice->client->email)<br>{{ $invoice->client->email }}@endif
                        @if ($invoice->client->tax_number)<br>IFU : {{ $invoice->client->tax_number }}@endif
                    </div>
                </td>
                <td class="right"><p class="eyebrow">Statut</p><span class="badge">{{ $invoice->status->label() }}</span></td>
            </tr>
        </table>

        <table class="items">
            <thead><tr><th class="description">Description</th><th class="quantity">Qté</th><th class="number unit-price">Prix unitaire</th><th class="number line-total">Total</th></tr></thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr><td class="description">{{ $item->description }}</td><td class="quantity">{{ number_format((float) $item->quantity, 2, ',', ' ') }}</td><td class="number unit-price">{{ $invoice->currency->format($item->unit_price) }}</td><td class="number line-total"><strong>{{ $invoice->currency->format($item->total) }}</strong></td></tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr><td class="muted">Sous-total</td><td class="amount">{{ $invoice->currency->format($invoice->subtotal) }}</td></tr>
            <tr><td class="muted">TVA ({{ number_format((float) $invoice->tax_rate, 2, ',', ' ') }} %)</td><td class="amount">{{ $invoice->currency->format($invoice->tax_amount) }}</td></tr>
            <tr class="grand-total"><td>Total</td><td class="amount">{{ $invoice->currency->format($invoice->total) }}</td></tr>
        </table>

        @if ($invoice->notes)<p class="note">{{ $invoice->notes }}</p>@endif

        <div class="terms"><strong>Conditions de paiement</strong><br>{{ $invoice->payment_terms ?: 'Paiement à la date d’échéance indiquée.' }}@if ($settings?->bank_name)<br><br>{{ $settings->bank_name }} · {{ $settings->bank_account }}@if ($settings->bank_swift) · SWIFT {{ $settings->bank_swift }}@endif @endif</div>
    </body>
</html>
