<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            ['name' => 'Swarovski'],
            ['name' => 'Mikuš Diamonds'],
            ['name' => 'Pandora'],
            ['name' => 'Cartier'],
            ['name' => 'Chopard'],
            ['name' => 'Bulgari'],
            ['name' => 'Piaget'],
        ];
        echo "Inserting brands...\n";
        Brand::insert($brands);
    }
}
?>