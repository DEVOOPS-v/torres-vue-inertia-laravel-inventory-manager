<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->with(['supplier', 'inventory'])
            ->when($request->input('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Keeps search parameters in pagination links

        return Inertia::render('Products/Index', [
            'products' => $products,
            'filters'  => $request->only(['search'])
        ]);
    }
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return Inertia::render('Products/Create', ['suppliers' => $suppliers]);
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());
        // Optionally create inventory record automatically
        $product->inventory()->create([
            'quantity' => 0,
            'location' => 'Unknown',
            'min_stock' => 5,
        ]);
        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $suppliers = Supplier::orderBy('name')->get();
        return Inertia::render('Products/Edit', [
            'product' => $product->load('supplier', 'inventory'),
            'suppliers' => $suppliers,
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
