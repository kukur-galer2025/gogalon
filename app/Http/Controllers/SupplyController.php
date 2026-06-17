<?php

namespace App\Http\Controllers;

use App\Models\Supply;
use Illuminate\Http\Request;

class SupplyController extends Controller
{
    public function index(Request $request)
    {
        $query = Supply::query();

        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('status') && $request->status != 'Semua') {
            if ($request->status == 'Habis') {
                $query->where('current_stock', '<=', 0);
            } elseif ($request->status == 'Menipis') {
                $query->where('current_stock', '>', 0)->whereRaw('current_stock < (min_stock * 2)');
            } elseif ($request->status == 'Aman') {
                $query->whereRaw('current_stock >= (min_stock * 2)');
            }
        }

        $supplies = $query->paginate(10);

        $stokAman    = Supply::whereRaw('current_stock >= (min_stock * 2)')->count();
        $stokMenipis = Supply::where('current_stock', '>', 0)->whereRaw('current_stock < (min_stock * 2)')->count();
        $stokHabis   = Supply::where('current_stock', '<=', 0)->count();

        $categories = \App\Models\Category::where('type', 'supply')->orderBy('name', 'asc')->get();

        return view('supplies.index', compact('supplies', 'stokAman', 'stokMenipis', 'stokHabis', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'category'      => 'required|string',
            'current_stock' => 'required|integer|min:0',
            'min_stock'     => 'required|integer|min:0',
            'add_stock'     => 'nullable|integer|min:0',
        ]);

        if (!empty($validated['add_stock'])) {
            $validated['current_stock'] += $validated['add_stock'];
        }
        unset($validated['add_stock']);

        $supply = Supply::create($validated);

        logHistory('Supply', 'tambah', "Tambah stok: {$supply->name} (stok: {$supply->current_stock})", null, $supply->toArray());

        return redirect()->route('supplies.index')->with('success', 'Stok berhasil ditambahkan.');
    }

    public function update(Request $request, Supply $supply)
    {
        $before = $supply->toArray();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'category'      => 'required|string',
            'current_stock' => 'required|integer|min:0',
            'min_stock'     => 'required|integer|min:0',
            'add_stock'     => 'nullable|integer|min:0',
        ]);

        if (!empty($validated['add_stock'])) {
            $validated['current_stock'] += $validated['add_stock'];
        }
        unset($validated['add_stock']);

        $supply->update($validated);

        logHistory('Supply', 'edit', "Edit stok: {$supply->name}", $before, $supply->fresh()->toArray());

        return redirect()->route('supplies.index')->with('success', 'Stok berhasil diupdate.');
    }

    public function destroy(Supply $supply)
    {
        $before = $supply->toArray();
        $supply->delete();

        logHistory('Supply', 'hapus', "Hapus stok: {$before['name']}", $before, null);

        return redirect()->route('supplies.index')->with('success', 'Stok berhasil dihapus.');
    }
}
