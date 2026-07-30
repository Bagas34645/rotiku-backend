<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id', 'name');

        $products = [
            ['name' => 'Roti Tawar', 'description' => 'Roti tawar lembut untuk sarapan.', 'category' => 'Roti', 'price' => 15000, 'stock' => 40],
            ['name' => 'Roti Coklat', 'description' => 'Roti isi coklat lumer.', 'category' => 'Roti', 'price' => 12000, 'stock' => 35],
            ['name' => 'Roti Keju', 'description' => 'Roti isi keju gurih.', 'category' => 'Roti', 'price' => 13000, 'stock' => 30],
            ['name' => 'Roti Pisang Coklat', 'description' => 'Roti isi pisang dan coklat.', 'category' => 'Roti', 'price' => 14000, 'stock' => 25],
            ['name' => 'Roti Sobek Isi Krim', 'description' => 'Roti sobek dengan isian krim vanila.', 'category' => 'Roti', 'price' => 18000, 'stock' => 20],
            ['name' => 'Roti Baguette', 'description' => 'Roti baguette ala Prancis.', 'category' => 'Roti', 'price' => 22000, 'stock' => 12],
            ['name' => 'Kue Bolu Pandan', 'description' => 'Bolu pandan lembut dan wangi.', 'category' => 'Kue', 'price' => 35000, 'stock' => 15],
            ['name' => 'Kue Bolu Marmer', 'description' => 'Bolu marmer coklat vanila.', 'category' => 'Kue', 'price' => 38000, 'stock' => 15],
            ['name' => 'Kue Brownies', 'description' => 'Brownies coklat padat dan legit.', 'category' => 'Kue', 'price' => 45000, 'stock' => 10],
            ['name' => 'Kue Cubit', 'description' => 'Kue cubit mini rasa coklat keju.', 'category' => 'Kue', 'price' => 10000, 'stock' => 30],
            ['name' => 'Kue Lapis Legit', 'description' => 'Kue lapis legit khas Nusantara.', 'category' => 'Kue', 'price' => 65000, 'stock' => 8],
            ['name' => 'Donat Gula', 'description' => 'Donat lembut taburan gula halus.', 'category' => 'Donat', 'price' => 8000, 'stock' => 50],
            ['name' => 'Donat Coklat', 'description' => 'Donat dengan topping coklat.', 'category' => 'Donat', 'price' => 9000, 'stock' => 45],
            ['name' => 'Croissant Original', 'description' => 'Croissant renyah dan mentega.', 'category' => 'Pastry', 'price' => 17000, 'stock' => 20],
            ['name' => 'Croissant Coklat', 'description' => 'Croissant isi coklat.', 'category' => 'Pastry', 'price' => 19000, 'stock' => 18],
        ];

        foreach ($products as $product) {
            $categoryName = $product['category'];
            unset($product['category']);
            $product['category_id'] = $categoryIds[$categoryName];

            Product::factory()->create($product);
        }
    }
}
