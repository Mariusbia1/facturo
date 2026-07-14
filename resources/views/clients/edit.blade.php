@extends('layouts.dashboard')

@section('title', 'Modifier le client')
@section('page-label', 'Clients')

@section('content')
    <x-page-header title="Modifier {{ $client->name }}" description="Mettez à jour les coordonnées et informations fiscales du client." />
    @include('clients.partials.form', ['client' => $client])
@endsection
