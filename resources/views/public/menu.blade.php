@extends('layouts.public')

@section('title', 'Carta · '.config('restaurant.name'))

@section('content')

    <h1 class="text-3xl font-bold">La nostra carta</h1>
    <p class="mt-2 text-stone-600">IVA inclòs. Si tens alguna al·lèrgia o intolerància, revisa la informació de cada plat o consulta el nostre personal.</p>

    @if ($categories->isEmpty())
        <p class="mt-8 rounded-lg bg-white p-6 shadow-sm">Encara no hi ha cap plat a la carta.</p>
    @else
        {{-- Índex ràpid de categories --}}
        <nav class="mt-6 flex flex-wrap gap-2">
            @foreach ($categories as $category)
                <a href="#categoria-{{ $category->id }}" class="rounded-full bg-amber-100 px-3 py-1 text-sm text-amber-900 hover:bg-amber-200">
                    {{ $category->name }}
                </a>
            @endforeach
        </nav>

        {{-- Plats agrupats per categoria --}}
        @foreach ($categories as $category)
            <section id="categoria-{{ $category->id }}" class="mt-10 scroll-mt-6">
                <h2 class="border-b border-amber-200 pb-2 text-2xl font-semibold">{{ $category->name }}</h2>
                @if ($category->description)
                    <p class="mt-1 text-stone-500">{{ $category->description }}</p>
                @endif

                <div class="mt-4 space-y-4">
                    @foreach ($category->dishes as $dish)
                        <article class="flex gap-4 rounded-lg bg-white p-4 shadow-sm">
                            @if ($dish->photo)
                                <img src="{{ $dish->photoUrl() }}" alt="{{ $dish->name }}" class="h-24 w-24 shrink-0 rounded object-cover">
                            @endif

                            <div class="flex-1">
                                <div class="flex justify-between gap-4">
                                    <h3 class="font-semibold">{{ $dish->name }}</h3>
                                    <span class="whitespace-nowrap font-semibold text-amber-800">{{ $dish->formattedPrice() }}</span>
                                </div>

                                @if ($dish->description)
                                    <p class="mt-1 text-sm text-stone-600">{{ $dish->description }}</p>
                                @endif

                                @if ($dish->allergens)
                                    <p class="mt-2 text-xs text-red-800">
                                        <strong>Al·lèrgens i info alimentària:</strong> {{ $dish->allergens }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif

@endsection
