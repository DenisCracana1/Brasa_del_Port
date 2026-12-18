{{-- Un sol formulari per crear i editar: $category->exists indica si ja és a la BD --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $category->exists ? 'Editar categoria' : 'Nova categoria' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST"
                      action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
                      class="space-y-5">
                    @csrf
                    @if ($category->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="name" value="Nom" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $category->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descripció (opcional)" />
                        <textarea id="description" name="description" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $category->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="position" value="Ordre a la carta (0, 1, 2...)" />
                        <x-text-input id="position" name="position" type="number" min="0" class="mt-1 block w-32" :value="old('position', $category->position ?? 0)" required />
                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Desar</x-primary-button>
                        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-600 underline">Cancel·lar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
