<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('position')->orderBy('name')->get();

        // Filtre opcional per categoria: /admin/dishes?category=3
        $dishes = Dish::with('category')
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.dishes.index', compact('dishes', 'categories'));
    }

    public function create()
    {
        return view('admin.dishes.form', [
            'dish' => new Dish(),
            'categories' => Category::orderBy('position')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateDish($request);

        // La foto és opcional. store() la desa a storage/app/public/dishes
        // i retorna la ruta relativa (p. ex. "dishes/abc123.jpg").
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('dishes', 'public');
        }

        Dish::create($data);

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Plat creat correctament.');
    }

    public function edit(Dish $dish)
    {
        return view('admin.dishes.form', [
            'dish' => $dish,
            'categories' => Category::orderBy('position')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $this->validateDish($request);

        if ($request->hasFile('photo')) {
            // Nova foto: esborrem l'antiga del disc i desem la nova
            $this->deletePhoto($dish);
            $data['photo'] = $request->file('photo')->store('dishes', 'public');
        } elseif ($request->boolean('remove_photo')) {
            // Casella "Treure la foto actual"
            $this->deletePhoto($dish);
            $data['photo'] = null;
        }

        $dish->update($data);

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Plat actualitzat correctament.');
    }

    public function destroy(Dish $dish)
    {
        $this->deletePhoto($dish);
        $dish->delete();

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Plat eliminat.');
    }

    /**
     * Valida el formulari i retorna les dades netes (sense el fitxer de la foto).
     */
    private function validateDish(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'allergens' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // màx. 2 MB
        ]);

        unset($data['photo']); // la foto es tracta a part (store / update)

        return $data;
    }

    private function deletePhoto(Dish $dish): void
    {
        if ($dish->photo) {
            Storage::disk('public')->delete($dish->photo);
        }
    }
}
