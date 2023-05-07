<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banners;
use Illuminate\Support\Facades\Storage;

class AdminBannerController extends Controller
{
    public function getBanners(){
        $banners = Banners::first();
        return view('admin-banners', ['banners' => $banners->image_path]);
    }

    public function removeBanner($index){
        $banners = Banners::first();
        $images = $banners->image_path;
        $url = $images[$index];
        Storage::delete('public/banners/' . basename($url));

        unset($images[$index]);

        $new_image_path = [];
        foreach ($images as $image) {
            array_push($new_image_path, $image);
        }

        
        $banners->image_path = $new_image_path;
        $banners->save();

        return redirect('/admin/banners');
    }

    public function addBanner(Request $request)
    {

        $banners = Banners::first();
        $urls = [];

        foreach ($request->file('images') as $image) {
            $path = $image->store('public/banners');
            // server path
            $url = Storage::url($path);
            array_push($urls, $url);
        }


        
        $banners->image_path = array_merge($banners->image_path, $urls);
        print_r($banners->image_path);
        $banners->save();
    

        return redirect('/admin/banners');
    }
}
