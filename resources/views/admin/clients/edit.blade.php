<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar client: {{ $client->fullName() }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('admin.clients.update', $client) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nom" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $client->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="surname" value="Cognoms" />
                        <x-text-input id="surname" name="surname" type="text" class="mt-1 block w-full" :value="old('surname', $client->surname)" required />
                        <x-input-error :messages="$errors->get('surname')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Correu electrònic" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $client->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="phone" value="Telèfon" />
                        <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full" :value="old('phone', $client->phone)" required />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Desar canvis</x-primary-button>
                        <a href="{{ route('admin.clients.index') }}" class="text-sm text-gray-600 underline">Cancel·lar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
