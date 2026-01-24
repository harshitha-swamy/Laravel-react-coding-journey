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
        Product::firstorCreate([
            'name' => 'USB Keyboard',
            'sku' => 'KB-001',
            'price' => 799.00,
            'stock' => 50,
        ]);

        Product::firstorCreate([
            'name' => 'Wireless Mouse',
            'sku' => 'MS-002',
            'price' => 499.00,
            'stock' => 100,
        ]);

        Product::firstorCreate([
            'name' => 'Wireless key',
            'sku' => 'MS-003',
            'price' => 99.00,
            'stock' => 100,
            'status'=> 'inactive',
        ]);
    }
}
