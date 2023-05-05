<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Material;
use App\Models\Gallery;
use App\Models\ProductDetails;
use App\Models\Product;

use Illuminate\Support\Facades\DB;

// use seeder classes
use Database\Seeders\CategorySeeder;
use Database\Seeders\BrandSeeder;
use Database\Seeders\MaterialSeeder;
use Database\Seeders\GallerySeeder;
use Database\Seeders\ProductDetailsSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\AddressSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\ShippingSeeder;
use Database\Seeders\AddressSeeder;
use Database\Seeders\UserSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call([
            CategorySeeder::class,
            BrandSeeder::class,
            MaterialSeeder::class,
            GallerySeeder::class,
            ProductDetailsSeeder::class,
            ProductSeeder::class,
            AddressSeeder::class,
            PaymentSeeder::class,
            ShippingSeeder::class,
            UserSeeder::class
        ]);
    }
}