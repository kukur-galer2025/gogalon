<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query()->withCount('sales')->withSum('sales', 'quantity');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        $customers = $query->orderBy('sales_sum_quantity', 'desc')->paginate(10);
        $totalCustomers = Customer::count();

        return view('customers.index', compact('customers', 'totalCustomers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3|unique:customers,name',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $customer = Customer::create($validated);
        
        logHistory('Pelanggan', 'tambah', "Tambah pelanggan: {$customer->name}", null, $customer->toArray());

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $before = $customer->toArray();

        $validated = $request->validate([
            'name' => 'required|min:3|unique:customers,name,' . $customer->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $customer->update($validated);

        logHistory('Pelanggan', 'edit', "Edit pelanggan: {$customer->name}", $before, $customer->fresh()->toArray());

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diupdate.');
    }

    public function destroy(Customer $customer)
    {
        $before = $customer->toArray();
        $customer->delete();

        logHistory('Pelanggan', 'hapus', "Hapus pelanggan: {$before['name']}", $before, null);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
