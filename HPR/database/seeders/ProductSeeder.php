<?php 

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Material;
use App\Models\Gallery;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        for ($i=0; $i < 5; $i++) { 
            $product = Product::create([
                'price' => $faker->randomFloat(2, 10, 100),
                'product_details_id' => ProductDetails::inRandomOrder()->first()->id,
                'material_id' => Material::inRandomOrder()->first()->id,
                'size' => $faker->randomFloat(2, 0.5, 5),
                'state' => $faker->numberBetween(0, 1),
                'gallery_id' => Gallery::inRandomOrder()->first()->id,
                'quantity' => $faker->numberBetween(10, 50),
            ]);
        }
    }
}
?>