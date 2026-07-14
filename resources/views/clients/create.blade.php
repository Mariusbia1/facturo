@extends('layouts.dashboard')

@section('title', 'Ajouter un client')
@section('page-label', 'Clients')

@section('content')
    <x-page-header title="Ajouter un client" description="Renseignez les coordonnées qui apparaîtront sur ses factures." />
    @include('clients.partials.form')
@endsection
