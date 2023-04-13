<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;

class MaterialSeeder extends Seeder
{
    public function run()
    {
        Material::create(['name' => 'Gold']);
        Material::create(['name' => 'Silver']);
        Material::create(['name' => 'Platinum']);
        Material::create(['name' => 'Diamond']);
        Material::create(['name' => 'Pearl']);
    }
}
?>
