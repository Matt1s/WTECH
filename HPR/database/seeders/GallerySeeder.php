<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // generate 100 galleries
        for ($i = 0; $i < 100; $i++) {
            $gallery = new Gallery;
            $gallery->image_path = [
                'https://via.placeholder.com/300x300'];
            $gallery->save();
            }
    }
}