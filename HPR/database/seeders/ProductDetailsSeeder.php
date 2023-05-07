<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductDetails;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Material;
use App\Models\Gallery;
use Faker\Factory as Faker;

class ProductDetailsSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        for ($i = 0; $i < 100; $i++) {
            $gallery = new Gallery;
            $gallery->image_path = [
                'https://via.placeholder.com/300x300'];
            $gallery->save();
            $productDetails = ProductDetails::create([
                'name' => $faker->unique()->word(),
                'description' => $faker->paragraph(),
                // category_id, must not be 1 or 2
                'category_id' => Category::where('id', '!=', 1)->where('id', '!=', 2)->inRandomOrder()->first()->id,
                'brand_id' => Brand::inRandomOrder()->first()->id,
                'material_id' => Material::inRandomOrder()->first()->id,
                'gallery_id' => $gallery->id,
            ]);
        }
    }
}

?>