@extends('layouts.public')

@section('title', 'Reserves · '.config('restaurant.name'))

@section('content')

    <h1 class="text-3xl font-bold">Reserves</h1>

    <div class="mt-6 rounded-lg bg-white p-6 shadow-sm">
        <p>Molt aviat podràs reservar taula en línia des d'aquesta pàgina.</p>
        <p class="mt-2">Mentrestant, truca'ns al <strong>{{ config('restaurant.phone') }}</strong> o escriu-nos a <strong>{{ config('restaurant.email') }}</strong>.</p>
        <p class="mt-4 text-sm text-stone-500">(La reserva en línia estarà disponible pròximament.)</p>
    </div>

@endsection
