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
        Product::insert(
            [
                 [
                    'category_id' => 1,
                    'name' => 'Paneer Biryani',
                    'image' => '',
                    'half_price' => 80,
                    'full_price' => 160
                ],
                [
                    'category_id' => 1,
                    'name' => 'Veg Biryani',
                    'image' => '',
                    'half_price' => 60,
                    'full_price' => 120
                ],
                [
                    'category_id' => 1,
                    'name' => 'Paneer Rice',
                    'image' => '',
                    'half_price' => 70,
                    'full_price' => 140
                ],
                [
                    'category_id' => 1,
                    'name' => 'Veg Rice',
                    'image' => '',
                    'half_price' => 60,
                    'full_price' => 120
                ],
                [
                    'category_id' => 1,
                    'name' => 'Jeera Rice',
                    'image' => '',
                    'half_price' => 50,
                    'full_price' => 100
                ],
                [
                    'category_id' => 1,
                    'name' => 'Curd Rice',
                    'image' => '',
                    'half_price' => 90,
                    'full_price' => 180
                ],
                [
                    'category_id' => 2,
                    'name' => 'Chicken Dam Biryani',
                    'image' => '',
                    'half_price' => 80,
                    'full_price' => 160
                ],
                [
                    'category_id' => 2,
                    'name' => 'Egg Biryani',
                    'image' => '',
                    'half_price' => 70,
                    'full_price' => 140
                ],
                [
                    'category_id' => 2,
                    'name' => 'Chicken Rice',
                    'image' => '',
                    'half_price' => 70,
                    'full_price' => 140
                ],
                [
                    'category_id' => 2,
                    'name' => 'Egg Rice',
                    'image' => '',
                    'half_price' => 60,
                    'full_price' => 120
                ],
                [
                    'category_id' => 2,
                    'name' => 'Chicken Pakoda',
                    'image' => '',
                    'half_price' => 70,
                    'full_price' => 140
                ],
                [
                    'category_id' => 3,
                    'name' => 'Paneer Chaumin',
                    'image' => '',
                    'half_price' => 50,
                    'full_price' => 100
                ],
                [
                    'category_id' => 3,
                    'name' => 'Chicken Chaumin',
                    'image' => '',
                    'half_price' => 50,
                    'full_price' => 100
                ],
                [
                    'category_id' => 3,
                    'name' => 'Veg Chaumin',
                    'image' => '',
                    'half_price' => 30,
                    'full_price' => 60
                ],
            ]
        );
    }
}
