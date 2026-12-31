<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->updateOrInsert(
            ['categoryid' => 2],
            [
                'categoryname' => 'Soft Drink',
                'description' => 'Soft drinks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );

        DB::table('products')->updateOrInsert(
            ['productid' => 16],
            [
                'productname' => 'Dunut 2',
                'price' => 0.25,
                'quantity' => 250,
                'amount' => 62.50,
                'description' => 'Test Food',
                'catid' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }
}
