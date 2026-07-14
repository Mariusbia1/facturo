@extends('layouts.dashboard')

@section('title', 'Mon profil')
@section('page-label', 'Profil')

@section('content')
    <x-page-header title="Mon profil" description="Gérez vos informations personnelles, votre mot de passe et votre compte." />
    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm"><div class="max-w-xl">@include('profile.partials.update-profile-information-form')</div></section>
        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm"><div class="max-w-xl">@include('profile.partials.update-password-form')</div></section>
        <section class="rounded-2xl border border-rose-200 bg-white p-6 shadow-sm xl:col-span-2"><div class="max-w-xl">@include('profile.partials.delete-user-form')</div></section>
    </div>
@endsection
