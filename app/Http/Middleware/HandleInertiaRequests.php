<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),

            // 1. Authentication Data
            'auth' => [
                'user' => $request->user(),
            ],

            // 2. Flash Messages (For your "Supplier Created" alerts)
            'flash' => [
                'message' => fn() => $request->session()->get('message'),
                'success' => fn() => $request->session()->get('success'),
                'error' => fn() => $request->session()->get('error'),
            ],

            // 3. Global CRUD Links (If you still want to use the crudLinks object)
            'crudLinks' => [
                'suppliers' => [
                    'index'   => route('suppliers.index'),
                    'create'  => route('suppliers.create'),
                    'store'   => route('suppliers.store'),
                    'edit'    => route('suppliers.edit', ['supplier' => '__id__']),
                    'destroy' => route('suppliers.destroy', ['supplier' => '__id__']),
                ]
            ],
        ];
    }
}
