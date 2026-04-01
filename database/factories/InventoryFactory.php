<?php

namespace Database\Factories;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'quantity' => $this->faker->numberBetween(0, 500),
            'location' => $this->faker->city,
            'last_restocked' => $this->faker->date(),
            'min_stock' => $this->faker->numberBetween(1, 20),
        ];
    }
}
