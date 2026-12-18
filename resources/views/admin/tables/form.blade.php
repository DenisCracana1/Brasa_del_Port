<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $table->exists ? 'Editar taula '.$table->name : 'Nova taula' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST"
                      action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}"
                      class="space-y-5">
                    @csrf
                    @if ($table->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="name" value="Nom identificatiu (p. ex. T01)" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-48" :value="old('name', $table->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="location" value="Ubicació (opcional: sala, terrassa...)" />
                        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $table->location)" />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    @if ($table->exists)
                        {{-- Les capacitats no es poden modificar --}}
                        <p class="rounded-md bg-gray-50 p-3 text-sm text-gray-700">
                            Capacitat: <strong>{{ $table->capacityLabel() }} persones</strong>.
                            No es pot modificar: si cal una capacitat diferent, crea una altra taula.
                        </p>
                    @else
                        <div class="flex gap-6">
                            <div>
                                <x-input-label for="min_capacity" value="Capacitat mínima" />
                                <x-text-input id="min_capacity" name="min_capacity" type="number" min="1" class="mt-1 block w-28" :value="old('min_capacity', 1)" required />
                                <x-input-error :messages="$errors->get('min_capacity')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="max_capacity" value="Capacitat màxima" />
                                <x-text-input id="max_capacity" name="max_capacity" type="number" min="1" class="mt-1 block w-28" :value="old('max_capacity', 2)" required />
                                <x-input-error :messages="$errors->get('max_capacity')" class="mt-2" />
                            </div>
                        </div>
                        <p class="text-sm text-gray-500">Atenció: un cop creada la taula, les capacitats no es poden canviar.</p>
                    @endif

                    <div>
                        {{-- Si la casella no es marca, el navegador no envia res: per això el hidden amb 0 --}}
                        <input type="hidden" name="is_enabled" value="0">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_enabled" value="1" class="rounded border-gray-300"
                                   @checked(old('is_enabled', $table->is_enabled))>
                            Habilitada (es pot assignar automàticament a les reserves)
                        </label>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Desar</x-primary-button>
                        <a href="{{ route('admin.tables.index') }}" class="text-sm text-gray-600 underline">Cancel·lar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
