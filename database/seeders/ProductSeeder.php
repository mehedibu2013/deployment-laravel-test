<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        \App\Models\Product::create([
            'name' => 'Product 1',
            'description' => 'Description for product 1',
            'price' => 19.99,
        ]);

        \App\Models\Product::create([
            'name' => 'Product 2',
            'description' => 'Description for product 2',
            'price' => 29.99,
        ]);
    }
}
