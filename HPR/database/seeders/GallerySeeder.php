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
        $gallery = new Gallery;
        $gallery->image_path = [
            'https://picsum.photos/id/237/200/300',
            'https://picsum.photos/id/238/200/300',
            'https://picsum.photos/id/239/200/300',
            'https://picsum.photos/id/240/200/300',
        ];
        $gallery->save();

        $gallery = new Gallery;
        $gallery->image_path = [
            'https://picsum.photos/id/241/200/300',
            'https://picsum.photos/id/242/200/300',
            'https://picsum.photos/id/243/200/300',
            'https://picsum.photos/id/244/200/300',
        ];
        $gallery->save();
    }
}