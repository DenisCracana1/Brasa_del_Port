<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $shift->exists ? 'Editar torn' : 'Nou torn' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST"
                      action="{{ $shift->exists ? route('admin.shifts.update', $shift) : route('admin.shifts.store') }}"
                      class="space-y-5">
                    @csrf
                    @if ($shift->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="name" value="Nom (opcional: Dinar, Sopar 1...)" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $shift->name)" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    @if ($shift->exists)
                        {{-- L'hora d'inici i la durada no es poden modificar --}}
                        <p class="rounded-md bg-gray-50 p-3 text-sm text-gray-700">
                            Horari: <strong>{{ $shift->startLabel() }} – {{ $shift->endLabel() }}</strong> ({{ $shift->duration_minutes }} min).
                            No es pot modificar: per canviar l'horari, deshabilita aquest torn i crea'n un de nou.
                        </p>
                    @else
                        <div class="flex flex-wrap gap-6">
                            <div>
                                <x-input-label for="start_time" value="Hora d'inici" />
                                <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-36" :value="old('start_time')" required />
                                <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="duration_minutes" value="Durada (minuts)" />
                                <x-text-input id="duration_minutes" name="duration_minutes" type="number" min="15" max="720" step="5" class="mt-1 block w-36" :value="old('duration_minutes', 90)" required />
                                <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
                            </div>
                        </div>
                        <p class="text-sm text-gray-500">Un torn pot acabar l'endemà (p. ex. 22:00 + 150 min = 00:30). Un cop creat, l'horari no es pot canviar.</p>
                    @endif

                    <div>
                        <input type="hidden" name="is_enabled" value="0">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="is_enabled" value="1" class="rounded border-gray-300"
                                   @checked(old('is_enabled', $shift->is_enabled))>
                            Habilitat (admet reserves noves)
                        </label>
                        <x-input-error :messages="$errors->get('is_enabled')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Desar</x-primary-button>
                        <a href="{{ route('admin.shifts.index') }}" class="text-sm text-gray-600 underline">Cancel·lar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
