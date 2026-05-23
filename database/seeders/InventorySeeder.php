<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $office = Category::create([
            'name' => 'Office Supplies',
            'slug' => 'office-supplies',
        ]);

        Item::create([
            'name' => 'Wireless Mouse',
            'sku' => 'ELEC-MOUSE-001',
            'description' => 'Ergonomic wireless mouse',
            'price' => 499.00,
            'quantity' => 25,
            'category_id' => $electronics->id,
            'is_active' => true,
        ]);

        Item::create([
            'name' => 'Keyboard',
            'sku' => 'ELEC-KB-001',
            'description' => 'Mechanical keyboard',
            'price' => 1299.00,
            'quantity' => 15,
            'category_id' => $electronics->id,
            'is_active' => true,
        ]);

        Item::create([
            'name' => 'A4 Paper Ream',
            'sku' => 'OFF-PAPER-001',
            'description' => '500 sheets A4 paper',
            'price' => 120.00,
            'quantity' => 100,
            'category_id' => $office->id,
            'is_active' => true,
        ]);
    }
}
