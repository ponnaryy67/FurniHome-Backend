<?php

namespace Database\Seeders;

use App\Models\{Category, Product};
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [id, name, category, price] : same id as products.js
        $items = [
            [1, 'Modern Sofa', 'Living Room', 450],
            [2, 'Dining Table', 'Dining Room', 620],
        ];

        foreach ($items as [$id, $name, $category, $price]) {
            Product::findOrNew($id)->forceFill([
                'id' => $id,
                'name' => $name,
                'category_id' => Category::firstOrCreate(['name' => $category])->id,
                'price' => $price,
                'stock' => 10,
            ])->save();
        }
    }
}



