<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/products.json'));

        $data = json_decode($json, true);

        foreach ($data as $product) {
            DB::table('products')->insert([
                'id' => $product['id'],
                'name' => $product['name'],
                'category_id' => $product['category'],
                'price' => $product['price'],
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
