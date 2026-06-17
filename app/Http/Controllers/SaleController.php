<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query()->orderBy('transaction_date', 'desc');

        if ($request->filled('search')) {
            $query->where('customer_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        $sales = $query->paginate(10);
        $totalGalon = Sale::whereDate('transaction_date', today())->sum('quantity');
        $totalPendapatan = Sale::whereDate('transaction_date', today())->sum('total_price');

        return view('sales.index', compact('sales', 'totalGalon', 'totalPendapatan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|min:3',
            'customer_phone'   => 'nullable|string',
            'transaction_date' => 'required|date|before_or_equal:today',
            'quantity'         => 'required|integer|min:1|max:999',
            'price_per_gallon' => 'required|integer|min:1',
            'payment_method'   => 'required|string',
            'note'             => 'nullable|string|max:200',
        ]);

        $validated['total_price'] = $validated['quantity'] * $validated['price_per_gallon'];

        $sale = Sale::create($validated);

        \App\Models\Customer::updateOrCreate(
            ['name' => $validated['customer_name']],
            ['phone' => $validated['customer_phone'] ?? '']
        );

        // Otomatis kurangi stok Tutup dan Tisu
        $supplies = \App\Models\Supply::where('name', 'like', '%tutup%')
            ->orWhere('name', 'like', '%tisu%')
            ->orWhere('name', 'like', '%tissue%')
            ->get();
        foreach($supplies as $supply) {
            $supply->decrement('current_stock', $validated['quantity']);
        }

        logHistory('Sales', 'tambah', "Tambah transaksi: {$sale->customer_name} ({$sale->quantity} galon)", null, $sale->toArray());

        return redirect()->route('sales.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, Sale $sale)
    {
        $before = $sale->toArray();

        $validated = $request->validate([
            'customer_name'    => 'required|min:3',
            'customer_phone'   => 'nullable|string',
            'transaction_date' => 'required|date|before_or_equal:today',
            'quantity'         => 'required|integer|min:1|max:999',
            'price_per_gallon' => 'required|integer|min:1',
            'payment_method'   => 'required|string',
            'note'             => 'nullable|string|max:200',
        ]);

        $validated['total_price'] = $validated['quantity'] * $validated['price_per_gallon'];

        $sale->update($validated);

        \App\Models\Customer::updateOrCreate(
            ['name' => $validated['customer_name']],
            ['phone' => $validated['customer_phone'] ?? '']
        );

        // Sesuaikan stok jika ada perubahan quantity
        $diff = $validated['quantity'] - $before['quantity'];
        if ($diff != 0) {
            $supplies = \App\Models\Supply::where('name', 'like', '%tutup%')
                ->orWhere('name', 'like', '%tisu%')
                ->orWhere('name', 'like', '%tissue%')
                ->get();
            foreach($supplies as $supply) {
                if ($diff > 0) {
                    $supply->decrement('current_stock', $diff);
                } else {
                    $supply->increment('current_stock', abs($diff));
                }
            }
        }

        logHistory('Sales', 'edit', "Edit transaksi: {$sale->customer_name}", $before, $sale->fresh()->toArray());

        return redirect()->route('sales.index')->with('success', 'Transaksi berhasil diupdate.');
    }

    public function destroy(Sale $sale)
    {
        $before = $sale->toArray();
        $sale->delete();

        logHistory('Sales', 'hapus', "Hapus transaksi: {$before['customer_name']}", $before, null);

        return redirect()->route('sales.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
