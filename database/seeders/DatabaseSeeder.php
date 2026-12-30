<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrNew(['email' => 'admin@furniture.test'])
            ->forceFill(['name' => 'Admin', 'password' => bcrypt('password'), 'role' => 'admin'])
            ->save();

        User::firstOrNew(['email' => 'customer@furniture.test'])
            ->forceFill(['name' => 'Customer', 'password' => bcrypt('password'), 'role' => 'customer'])
            ->save();
        Category::whereIn('name', ['Sofas', 'Tables', 'Chairs', 'Beds'])->whereDoesntHave('products')->delete();

        foreach (['Living Room', 'Bedroom', 'Dining Room', 'Office', 'Kitchen', 'Decorative'] as $name) {
            $category = Category::firstOrCreate(['name' => $name]);
            \App\Models\Product::firstOrCreate(
                ['name' => $name . ' sample'],
                ['category_id' => $category->id, 'price' => 100, 'stock' => 5]
            );
        }

    }
}



