<!DOCTYPE html>
<html lang="fr">
    <head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $invoice->number }}</title>@vite(['resources/css/app.css'])</head>
    <body class="bg-stone-200 py-8 print:bg-white print:py-0"><div class="print-hidden mx-auto mb-5 flex max-w-4xl justify-end gap-3 px-4"><button onclick="window.print()" class="rounded-xl bg-stone-950 px-5 py-3 text-sm font-semibold text-white">Imprimer / Enregistrer en PDF</button><button onclick="window.close()" class="rounded-xl border border-stone-300 bg-white px-5 py-3 text-sm font-semibold">Fermer</button></div>@include('invoices.partials.document')</body>
</html>
