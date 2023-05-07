<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banners;


class BannersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $banners = new Banners();
        $banners->image_path = [
                'https://via.placeholder.com/900x300',
                'https://via.placeholder.com/1200x300',
                'https://via.placeholder.com/1600x500',
                'https://via.placeholder.com/1920x500',
            ];
        $banners->save();
    }
}
