<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        // withCount('dishes') afegeix l'atribut dishes_count a cada categoria
        $categories = Category::withCount('dishes')
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        // Passem una categoria buida: el mateix formulari serveix per crear i editar
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validateCategory($request));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria creada correctament.');
    }

    // Route model binding: Laravel busca la categoria pel {category} de la URL (404 si no existeix)
    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validateCategory($request, $category));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria actualitzada correctament.');
    }

    public function destroy(Category $category)
    {
        // No deixem esborrar una categoria amb plats (la BD tampoc ho permetria)
        if ($category->dishes()->exists()) {
            return back()->with('error', "No es pot eliminar «{$category->name}» perquè té plats. Mou-los o elimina'ls primer.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria eliminada.');
    }

    /**
     * Regles de validació compartides per store() i update().
     * A update() ignorem la mateixa categoria a la regla unique.
     */
    private function validateCategory(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'position' => ['required', 'integer', 'min:0'],
        ]);
    }
}
