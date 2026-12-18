<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories de la carta</h2>
            <a href="{{ route('admin.categories.create') }}" class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">+ Nova categoria</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.flash')

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Ordre</th>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Descripció</th>
                            <th class="px-4 py-3">Plats</th>
                            <th class="px-4 py-3 text-right">Accions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-4 py-3">{{ $category->position }}</td>
                                <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ \Illuminate\Support\Str::limit($category->description, 60) }}</td>
                                <td class="px-4 py-3">{{ $category->dishes_count }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-600 hover:underline">Editar</a>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline ms-3"
                                          onsubmit="return confirm('Segur que vols eliminar aquesta categoria?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Encara no hi ha categories.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
