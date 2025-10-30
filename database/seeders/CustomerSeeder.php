<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(database_path('data/customers.json'));

        $data = json_decode($json, true);

        foreach ($data as $customer) {
            DB::table('customers')->insert([
                'id' => $customer['id'],
                'name' => $customer['name'],
                'since' => $customer['since'],
                'revenue' => $customer['revenue'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
