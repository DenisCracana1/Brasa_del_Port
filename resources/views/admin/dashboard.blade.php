<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panell d'administració</h2>
    </x-slot>

    @php
        // [etiqueta, número, enllaç]
        $cards = [
            ['Reserves pendents', $upcomingCount, route('admin.reservations.index')],
            ['Taules habilitades', $tablesCount, route('admin.tables.index')],
            ['Torns habilitats', $shiftsCount, route('admin.shifts.index')],
            ['Categories', $categoriesCount, route('admin.categories.index')],
            ['Plats', $dishesCount, route('admin.dishes.index')],
            ['Clients registrats', $clientsCount, route('admin.clients.index')],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-6 text-gray-600">Hola, {{ Auth::user()->name }}. Des d'aquí gestiones {{ config('restaurant.name') }}.</p>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($cards as [$label, $count, $url])
                    <a href="{{ $url }}" class="block rounded-lg bg-white p-6 shadow-sm hover:shadow">
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                        <p class="mt-1 text-3xl font-semibold">{{ $count }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
