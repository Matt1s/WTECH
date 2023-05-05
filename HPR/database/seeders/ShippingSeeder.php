<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shipping;

class ShippingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Shipping::create([
            'name' => 'Slovenská pošta',
            'price' => 2.99,
        ]);

        Shipping::create([
            'name' => 'DHL',
            'price' => 4.99,
        ]);

        Shipping::create([
            'name' => 'Zásielkovňa',
            'price' => 3.99,
        ]);

        Shipping::create([
            'name' => 'Osobný odber',
            'price' => 0.00,
        ]);
    }
}
