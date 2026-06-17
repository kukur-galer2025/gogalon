<?php

namespace App\Http\Controllers;

use App\Models\Cost;
use Illuminate\Http\Request;

class CostController extends Controller
{
    public function index(Request $request)
    {
        $query = Cost::query()->orderBy('cost_date', 'desc');

        if ($request->filled('category') && $request->category != 'Semua') {
            $query->where('category', $request->category);
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('cost_date', [$request->start_date, $request->end_date]);
        }

        $costs = $query->paginate(10);
        $totalPengeluaran = Cost::whereYear('cost_date', now()->year)
            ->whereMonth('cost_date', now()->month)
            ->sum('amount');

        $categories = \App\Models\Category::where('type', 'cost')->orderBy('name', 'asc')->get();
        $supplies = \App\Models\Supply::orderBy('name', 'asc')->get();

        return view('costs.index', compact('costs', 'totalPengeluaran', 'categories', 'supplies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category'    => 'required|string',
            'cost_date'   => 'required|date',
            'description' => 'required|string|max:255',
            'amount'      => 'nullable|numeric|min:0',
            'supply_id'   => 'nullable|exists:supplies,id',
            'quantity'    => 'nullable|integer|min:1',
            'unit_price'  => 'nullable|numeric|min:0',
        ]);

        if (!empty($validated['quantity']) && !empty($validated['unit_price'])) {
            $validated['amount'] = $validated['quantity'] * $validated['unit_price'];
        }

        $cost = Cost::create($validated);

        if ($validated['category'] === 'Bahan Baku' && !empty($validated['supply_id']) && !empty($validated['quantity'])) {
            $supply = \App\Models\Supply::find($validated['supply_id']);
            if ($supply) {
                $supply->increment('current_stock', $validated['quantity']);
            }
        }

        logHistory('Cost', 'tambah', "Tambah pengeluaran: {$cost->description} (Rp " . number_format($cost->amount ?? 0, 0, ',', '.') . ")", null, $cost->toArray());

        return redirect()->route('costs.index')->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, Cost $cost)
    {
        $before = $cost->toArray();

        $validated = $request->validate([
            'category'    => 'required|string',
            'cost_date'   => 'required|date',
            'description' => 'required|string|max:255',
            'amount'      => 'nullable|numeric|min:0',
            'supply_id'   => 'nullable|exists:supplies,id',
            'quantity'    => 'nullable|integer|min:1',
            'unit_price'  => 'nullable|numeric|min:0',
        ]);

        if (!empty($validated['quantity']) && !empty($validated['unit_price'])) {
            $validated['amount'] = $validated['quantity'] * $validated['unit_price'];
        }

        $cost->update($validated);

        logHistory('Cost', 'edit', "Edit pengeluaran: {$cost->description}", $before, $cost->fresh()->toArray());

        return redirect()->route('costs.index')->with('success', 'Pengeluaran berhasil diupdate.');
    }

    public function destroy(Cost $cost)
    {
        $before = $cost->toArray();
        $cost->delete();

        logHistory('Cost', 'hapus', "Hapus pengeluaran: {$before['description']}", $before, null);

        return redirect()->route('costs.index')->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
