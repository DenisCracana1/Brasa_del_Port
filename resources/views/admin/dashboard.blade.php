<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panell d'administració</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-6 text-gray-600">Hola, {{ Auth::user()->name }}. Des d'aquí gestiones la carta i els clients de {{ config('restaurant.name') }}.</p>

            <div class="grid gap-6 md:grid-cols-3">
                <a href="{{ route('admin.categories.index') }}" class="block rounded-lg bg-white p-6 shadow-sm hover:shadow">
                    <p class="text-sm text-gray-500">Categories</p>
                    <p class="mt-1 text-3xl font-semibold">{{ $categoriesCount }}</p>
                </a>
                <a href="{{ route('admin.dishes.index') }}" class="block rounded-lg bg-white p-6 shadow-sm hover:shadow">
                    <p class="text-sm text-gray-500">Plats</p>
                    <p class="mt-1 text-3xl font-semibold">{{ $dishesCount }}</p>
                </a>
                <a href="{{ route('admin.clients.index') }}" class="block rounded-lg bg-white p-6 shadow-sm hover:shadow">
                    <p class="text-sm text-gray-500">Clients registrats</p>
                    <p class="mt-1 text-3xl font-semibold">{{ $clientsCount }}</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
