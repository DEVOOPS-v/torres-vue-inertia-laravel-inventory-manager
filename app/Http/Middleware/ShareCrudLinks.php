<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ShareCrudLinks
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Define the CRUD links for all resources
        $crudLinks = [
            'suppliers' => [
                'index'   => route('suppliers.index'),
                'create'  => route('suppliers.create'),
                'store'   => route('suppliers.store'),
                'edit'    => route('suppliers.edit', ['supplier' => '__id__']),
                'destroy' => route('suppliers.destroy', ['supplier' => '__id__']),
            ],
            'products' => [
                'index'   => route('products.index'),
                'create'  => route('products.create'),
                'store'   => route('products.store'),
                'edit'    => route('products.edit', ['product' => '__id__']),
                'destroy' => route('products.destroy', ['product' => '__id__']),
            ],
            'inventories' => [
                'index'   => route('inventories.index'),
                'create'  => route('inventories.create'),
                'store'   => route('inventories.store'),
                'edit'    => route('inventories.edit', ['inventory' => '__id__']),
                'destroy' => route('inventories.destroy', ['inventory' => '__id__']),
            ],
        ];

        // Share the crudLinks with all Inertia responses
        Inertia::share('crudLinks', $crudLinks);

        return $next($request);
    }
}
