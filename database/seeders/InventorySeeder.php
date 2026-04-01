<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // For each product, create an inventory record (assuming one-to-one)
        $products = \App\Models\Product::all();
        foreach ($products as $product) {
            Inventory::factory()->create(['product_id' => $product->id]);
        }
    }
}
