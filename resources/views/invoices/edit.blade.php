@extends('layouts.dashboard')

@section('title', 'Modifier la facture')
@section('page-label', 'Factures')

@section('content')
    <x-page-header title="Modifier {{ $invoice->number }}" description="Ajustez les informations et prestations de cette facture." />
    @include('invoices.partials.form', ['invoice' => $invoice])
@endsection
