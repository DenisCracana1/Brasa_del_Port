<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $dish->exists ? 'Editar plat' : 'Nou plat' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                {{-- enctype="multipart/form-data" és OBLIGATORI per pujar fitxers --}}
                <form method="POST"
                      action="{{ $dish->exists ? route('admin.dishes.update', $dish) : route('admin.dishes.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-5">
                    @csrf
                    @if ($dish->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <x-input-label for="category_id" value="Categoria" />
                        <select id="category_id" name="category_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">— Tria una categoria —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $dish->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="name" value="Nom del plat" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $dish->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descripció (opcional)" />
                        <textarea id="description" name="description" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $dish->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="price" value="Preu (€)" />
                        <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-40" :value="old('price', $dish->price)" required />
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="allergens" value="Al·lèrgens i informació alimentària (opcional)" />
                        <textarea id="allergens" name="allergens" rows="2" placeholder="Ex.: Gluten, lactis, ous. Vegetarià."
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('allergens', $dish->allergens) }}</textarea>
                        <x-input-error :messages="$errors->get('allergens')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="photo" value="Fotografia (opcional · jpg, png o webp · màx. 2 MB)" />

                        @if ($dish->photo)
                            <div class="mt-2 flex items-center gap-4">
                                <img src="{{ $dish->photoUrl() }}" alt="" class="h-20 w-20 rounded object-cover">
                                <label class="flex items-center gap-2 text-sm text-gray-600">
                                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-gray-300">
                                    Treure la foto actual
                                </label>
                            </div>
                        @endif

                        <input id="photo" name="photo" type="file" accept="image/*" class="mt-2 block w-full text-sm">
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Desar</x-primary-button>
                        <a href="{{ route('admin.dishes.index') }}" class="text-sm text-gray-600 underline">Cancel·lar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
