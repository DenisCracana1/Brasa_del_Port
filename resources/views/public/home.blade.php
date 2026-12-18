@extends('layouts.public')

@section('content')

    {{-- Capçalera: identitat del restaurant --}}
    <section class="text-center py-8">
        <p class="text-sm uppercase tracking-widest text-amber-700">{{ config('restaurant.cuisine') }}</p>
        <h1 class="mt-2 text-4xl font-bold">{{ config('restaurant.name') }}</h1>
        <p class="mt-4 max-w-2xl mx-auto text-lg text-stone-600">{{ config('restaurant.description') }}</p>

        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ route('menu') }}" class="rounded-md bg-amber-700 px-5 py-2.5 text-white hover:bg-amber-800">Veure la carta</a>
            <a href="{{ route('reservations.create') }}" class="rounded-md border border-amber-700 px-5 py-2.5 text-amber-800 hover:bg-amber-50">Reservar taula</a>
        </div>
    </section>

    {{-- Informació general --}}
    <section class="mt-6 grid gap-6 md:grid-cols-3">
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-amber-800">On som</h2>
            <p class="mt-2">{{ config('restaurant.address') }}<br>{{ config('restaurant.city') }}</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-amber-800">Horari</h2>
            <ul class="mt-2 space-y-1">
                @foreach (config('restaurant.opening_hours') as $line)
                    <li>{{ $line }}</li>
                @endforeach
            </ul>
            <p class="mt-2 text-sm text-stone-500">Tancat: {{ config('restaurant.day_names')[config('restaurant.closed_day')] }}</p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-amber-800">Contacte</h2>
            <p class="mt-2">Tel. {{ config('restaurant.phone') }}<br>{{ config('restaurant.email') }}</p>
        </div>
    </section>

    {{-- Alguns plats de la carta --}}
    @if ($featured->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-2xl font-semibold">De la nostra carta</h2>
            <div class="mt-4 grid gap-6 md:grid-cols-3">
                @foreach ($featured as $dish)
                    <article class="rounded-lg bg-white p-5 shadow-sm">
                        <p class="text-xs uppercase text-stone-500">{{ $dish->category->name }}</p>
                        <h3 class="mt-1 font-semibold">{{ $dish->name }}</h3>
                        <p class="mt-1 text-amber-800">{{ $dish->formattedPrice() }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

@endsection
