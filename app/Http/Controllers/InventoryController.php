<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Http\Requests\InventoryRequest;
use Inertia\Inertia;

class InventoryController extends Controller
{
    // InventoryController.php

    public function index()
    {
        $inventories = Inventory::with('product')
            // Filter by product name or location if search is present
            ->when(request('search'), function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhere('location', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10) // This creates the .data and .links properties
            ->withQueryString();

        return Inertia::render('Inventories/Index', [
            'inventories' => $inventories,
            'filters' => request()->only(['search']) // Pass this so the search input stays filled
        ]);
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return Inertia::render('Inventories/Create', ['products' => $products]);
    }

    public function store(InventoryRequest $request)
    {
        Inventory::updateOrCreate(
            ['product_id' => $request->product_id],
            $request->validated()
        );
        return redirect()->route('inventories.index')->with('success', 'Inventory saved.');
    }

    public function edit(Inventory $inventory)
    {
        $products = Product::orderBy('name')->get();
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory->load('product'),
            'products' => $products,
        ]);
    }

    public function update(InventoryRequest $request, Inventory $inventory)
    {
        $inventory->update($request->validated());
        return redirect()->route('inventories.index')->with('success', 'Inventory updated.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Inventory record deleted.');
    }
}
