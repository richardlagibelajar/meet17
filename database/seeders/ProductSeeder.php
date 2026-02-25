<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Product::create([
            'name' => 'laptop asus',
            'price' => 100,
            'stock' => 50,
        ]);

        Product::create([
            'name' => 'laptop acer',
            'price' => 250,
            'stock' => 15,
        ]);

        Product::create([
            'name' => 'laptop samsung',
            'price' => 300,
            'stock' => 80,
        ]);

    }
}
