<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Address;


class AddressSeeder extends Seeder
{
    public function run()
    {
        Address::create([
            'country' => 'Slovensko',
            'town' => 'Bratislava',
            'street' => 'Staré Grunty',
            'number' => 53,
            'postcode' => 'Postcode 1',
        ]);

        Address::create([
            'country' => 'Country 2',
            'town' => 'Town 2',
            'street' => 'Street 2',
            'number' => 2,
            'postcode' => 'Postcode 2',
        ]);
    }
}
