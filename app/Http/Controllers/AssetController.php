<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }

        if ($request->filled('condition') && $request->condition != 'Semua') {
            $query->where('condition', $request->condition);
        }

        $assets = $query->paginate(10);
        $totalNilai = Asset::where('condition', '!=', 'Rusak')->get()->sum(fn($a) => $a->unit * $a->price);

        $categories = \App\Models\Category::where('type', 'asset')->orderBy('name', 'asc')->get();

        return view('assets.index', compact('assets', 'totalNilai', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'category'      => 'required|string',
            'unit'          => 'required|integer|min:1',
            'price'         => 'required|integer|min:0',
            'condition'     => 'required|string',
            'purchase_date' => 'nullable|date',
        ]);

        $asset = Asset::create($validated);

        logHistory('Asset', 'tambah', "Tambah aset: {$asset->name}", null, $asset->toArray());

        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function update(Request $request, Asset $asset)
    {
        $before = $asset->toArray();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'category'      => 'required|string',
            'unit'          => 'required|integer|min:1',
            'price'         => 'required|integer|min:0',
            'condition'     => 'required|string',
            'purchase_date' => 'nullable|date',
        ]);

        $asset->update($validated);

        logHistory('Asset', 'edit', "Edit aset: {$asset->name}", $before, $asset->fresh()->toArray());

        return redirect()->route('assets.index')->with('success', 'Aset berhasil diupdate.');
    }

    public function destroy(Asset $asset)
    {
        $before = $asset->toArray();
        $asset->delete();

        logHistory('Asset', 'hapus', "Hapus aset: {$before['name']}", $before, null);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }
}
