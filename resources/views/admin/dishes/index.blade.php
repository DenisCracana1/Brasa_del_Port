<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Plats de la carta</h2>
            <a href="{{ route('admin.dishes.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">+ Nou plat</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            {{-- Filtre per categoria (formulari GET: afegeix ?category=ID a la URL) --}}
            <form method="GET" action="{{ route('admin.dishes.index') }}" class="mb-4 flex items-center gap-3">
                <select name="category" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Totes les categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-md bg-white px-3 py-2 text-sm shadow-sm ring-1 ring-gray-300 hover:bg-gray-50">Filtrar</button>
            </form>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Categoria</th>
                            <th class="px-4 py-3">Preu</th>
                            <th class="px-4 py-3">Al·lèrgens</th>
                            <th class="px-4 py-3 text-right">Accions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($dishes as $dish)
                            <tr>
                                <td class="px-4 py-3">
                                    @if ($dish->photo)
                                        <img src="{{ $dish->photoUrl() }}" alt="" class="h-12 w-12 rounded object-cover">
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $dish->name }}</td>
                                <td class="px-4 py-3">{{ $dish->category->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $dish->formattedPrice() }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ \Illuminate\Support\Str::limit($dish->allergens, 40) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.dishes.edit', $dish) }}" class="text-indigo-600 hover:underline">Editar</a>

                                    <form method="POST" action="{{ route('admin.dishes.destroy', $dish) }}" class="inline ms-3"
                                          onsubmit="return confirm('Segur que vols eliminar aquest plat?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">No hi ha plats.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $dishes->links() }}</div>
        </div>
    </div>
</x-app-layout>
