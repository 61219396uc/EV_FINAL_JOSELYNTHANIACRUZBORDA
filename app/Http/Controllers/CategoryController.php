<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/** CRUD de categorías (solo administrador, protegido por RoleMiddleware en routes/web.php). */
class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Category::withCount('donations')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('categories.create', ['category' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => ['required', 'string', 'max:80', 'unique:categories,name']]));

        return redirect()->route('categories.index')->with('ok', 'Categoría creada.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate(['name' => ['required', 'string', 'max:80', 'unique:categories,name,'.$category->id]]));

        return redirect()->route('categories.index')->with('ok', 'Categoría actualizada.');
    }

    public function destroy(Category $category)
    {
        if ($category->donations()->exists()) {
            return back()->withErrors(['name' => 'No se puede eliminar: tiene donaciones asociadas.']);
        }
        $category->delete();

        return redirect()->route('categories.index')->with('ok', 'Categoría eliminada.');
    }
}
