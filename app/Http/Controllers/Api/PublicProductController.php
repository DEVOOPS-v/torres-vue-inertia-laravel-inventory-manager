<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PublicProductController extends Controller
{
    /**
     * Display a paginated list of products with search capabilities.
     * Accessible to the public for external integrations.
     */
    public function index(Request $request): JsonResponse
    {
        $products = Product::query()
            ->with(['supplier:id,name', 'inventory:id,product_id,quantity,location'])
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        // Transforming the data structure for a cleaner API response
        $products->getCollection()->transform(function ($product) {
            return [
                'identity' => [
                    'sku'  => $product->sku,
                    'name' => $product->name,
                ],
                'pricing' => [
                    'amount'   => number_format($product->price, 2),
                    'currency' => 'USD',
                ],
                'availability' => [
                    'in_stock' => ($product->inventory->quantity ?? 0) > 0,
                    'quantity' => $product->inventory->quantity ?? 0,
                    'location' => $product->inventory->location ?? 'Main Warehouse',
                ],
                'brand' => $product->supplier->name ?? 'FLUX Internal',
            ];
        });

        return response()->json([
            'status'  => 'success',
            'meta'    => [
                'system'    => 'Manager v1.0',
                'developer' => 'Clifford Torres',
                'timestamp' => now()->toIso8601String(),
            ],
            'payload' => $products
        ], 200);
    }
}
