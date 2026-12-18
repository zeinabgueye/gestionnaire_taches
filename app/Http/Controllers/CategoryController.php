<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('nom')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100|unique:categories,nom',
            'description' => 'nullable|string|max:1000',
        ]);

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Catégorie ajoutée.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:100', Rule::unique('categories', 'nom')->ignore($category->id)],
            'description' => 'nullable|string|max:1000',
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category)
    {
        // On refuse de supprimer une catégorie qui contient encore des produits
        if ($category->products()->exists()) {
            return back()->with('error', 'Impossible de supprimer : cette catégorie contient des produits.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée.');
    }
}
