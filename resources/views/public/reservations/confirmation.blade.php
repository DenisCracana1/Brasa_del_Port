@extends('layouts.public')

@section('title', 'Reserva confirmada · '.config('restaurant.name'))

@section('content')

    <div class="mx-auto max-w-xl rounded-lg bg-white p-8 text-center shadow-sm">
        <p class="text-sm font-semibold text-green-700">Reserva confirmada</p>
        <h1 class="mt-2 text-2xl font-bold">Gràcies, {{ $reservation->customer_name }}!</h1>

        <p class="mt-6 text-sm text-stone-500">El teu localitzador</p>
        <p class="mt-1 font-mono text-4xl font-bold tracking-widest text-amber-800">{{ $reservation->locator }}</p>

        <dl class="mt-8 grid grid-cols-2 gap-3 text-left text-sm">
            <dt class="text-stone-500">Data</dt>
            <dd class="font-medium">{{ $reservation->starts_at->format('d/m/Y') }}</dd>

            <dt class="text-stone-500">Hora</dt>
            <dd class="font-medium">{{ $reservation->starts_at->format('H:i') }} – {{ $reservation->ends_at->format('H:i') }}</dd>

            <dt class="text-stone-500">Torn</dt>
            <dd class="font-medium">{{ $reservation->shift_name }}</dd>

            <dt class="text-stone-500">Comensals</dt>
            <dd class="font-medium">{{ $reservation->party_size }}</dd>

            <dt class="text-stone-500">Taula</dt>
            <dd class="font-medium">{{ $reservation->table_name }}</dd>

            <dt class="text-stone-500">Contacte</dt>
            <dd class="font-medium">{{ $reservation->customerFullName() }}<br>{{ $reservation->customer_email }}<br>{{ $reservation->customer_phone }}</dd>
        </dl>

        <p class="mt-8 text-sm text-stone-500">Guarda el localitzador. Per canviar la data o el torn, truca'ns al {{ config('restaurant.phone') }}.</p>

        <div class="mt-6 flex justify-center gap-4 text-sm">
            <a href="{{ route('home') }}" class="underline">Tornar a l'inici</a>
            @auth
                <a href="{{ route('reservations.mine') }}" class="underline">Les meves reserves</a>
            @endauth
        </div>
    </div>

@endsection
