<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'cost'); // Default tab is cost
        $categories = Category::where('type', $type)->orderBy('name', 'asc')->paginate(15);
        $totalCategories = Category::count();

        return view('categories.index', compact('categories', 'type', 'totalCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|unique:categories,name,NULL,id,type,' . $request->type,
            'type' => 'required|in:cost,asset,supply',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index', ['type' => $request->type])
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|unique:categories,name,' . $category->id . ',id,type,' . $category->type,
            'type' => 'required|in:cost,asset,supply',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index', ['type' => $category->type])
            ->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(Category $category)
    {
        $type = $category->type;
        $category->delete();

        return redirect()->route('categories.index', ['type' => $type])
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
