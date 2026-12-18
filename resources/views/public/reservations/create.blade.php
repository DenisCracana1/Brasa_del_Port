@extends('layouts.public')

@section('title', 'Reserves · '.config('restaurant.name'))

@section('content')

    <h1 class="text-3xl font-bold">Reserva taula</h1>
    <p class="mt-2 text-stone-600">
        Tria el dia, el torn i quantes persones sereu. Assignarem automàticament la taula més adequada.
        Tanquem els <strong>{{ strtolower(config('restaurant.day_names')[config('restaurant.closed_day')]) }}</strong>.
    </p>

    @if ($shifts->isEmpty() || $maxPartySize === 0)
        <p class="mt-8 rounded-lg bg-white p-6 shadow-sm">Ara mateix no s'admeten reserves en línia. Truca'ns al {{ config('restaurant.phone') }}.</p>
    @else
        <form method="POST" action="{{ route('reservations.store') }}" class="mt-8 space-y-8">
            @csrf

            {{-- 01 · Cercar --}}
            <section class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">1. Quan i quants</h2>

                <div class="mt-4 grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="date" class="block text-sm font-medium">Data</label>
                        <input id="date" name="date" type="date" required min="{{ now()->format('Y-m-d') }}" value="{{ old('date') }}"
                               class="mt-1 block w-full rounded-md border-stone-300 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        @error('date') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="shift_id" class="block text-sm font-medium">Torn</label>
                        <select id="shift_id" name="shift_id" required
                                class="mt-1 block w-full rounded-md border-stone-300 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                            <option value="">— Tria un torn —</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift->id }}" @selected(old('shift_id') == $shift->id)>{{ $shift->label() }}</option>
                            @endforeach
                        </select>
                        @error('shift_id') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="party_size" class="block text-sm font-medium">Comensals</label>
                        <input id="party_size" name="party_size" type="number" required min="1" max="{{ $maxPartySize }}" value="{{ old('party_size', 2) }}"
                               class="mt-1 block w-full rounded-md border-stone-300 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        @error('party_size') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- 03 · Identificar --}}
            <section class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">2. Dades de contacte</h2>

                @if ($user)
                    {{-- Client registrat: es fan servir les dades del perfil --}}
                    <p class="mt-3">Reservaràs amb les dades del teu perfil:</p>
                    <p class="mt-2 font-medium">{{ $user->fullName() }} · {{ $user->email }} · {{ $user->phone }}</p>
                    <p class="mt-2 text-sm text-stone-500">Si no són correctes, <a href="{{ route('profile.edit') }}" class="underline">modifica-les al teu perfil</a>.</p>
                @else
                    <p class="mt-2 text-sm text-stone-500">
                        No cal compte. Si en tens, <a href="{{ route('login') }}" class="underline">inicia sessió</a> i les teves dades s'ompliran soles.
                    </p>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        @foreach (['name' => 'Nom', 'surname' => 'Cognoms', 'email' => 'Correu electrònic', 'phone' => 'Telèfon'] as $field => $label)
                            <div>
                                <label for="{{ $field }}" class="block text-sm font-medium">{{ $label }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" required value="{{ old($field) }}"
                                       type="{{ $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'text') }}"
                                       class="mt-1 block w-full rounded-md border-stone-300 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                                @error($field) <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <button type="submit" class="rounded-md bg-amber-700 px-6 py-3 font-semibold text-white hover:bg-amber-800">
                Confirmar la reserva
            </button>
        </form>
    @endif

@endsection
