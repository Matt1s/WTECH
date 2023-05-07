<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Banners;

class IndexController extends Controller
{
    public function index()
    {

        $categories = Category::all();

        $this->categoryMan = array();
        $this->categoryWoman = array();

        for ($i=0; $i < count($categories); $i++) {
            if ($categories[$i]['parent_category_id'] == 1){
                array_push($this->categoryMan, $categories[$i]);
            }
            else if ($categories[$i]['parent_category_id'] == 2){
                array_push($this->categoryWoman, $categories[$i]);
            }
        }

        $products_display_ready = array();

        $products = Product::all();

        $product_count = count($products);

        for ($i = 0; $i < 7; $i++) {
            $product = Product::where('id', rand(1, $product_count))->first();
            $product_details = ProductDetails::where('id', $product->product_details_id)->first();
            $image = $product_details->gallery->image_path[0]; 
            $product = array(
                'id' => $product_details->id,
                'name' => strtoupper($product_details->name),
                'description' => $product_details->description,
                'price' => $product->price,
                'image' => $image,
            );
            array_push($products_display_ready, $product);
        }

        $banners = Banners::first();
        return view('index', ['categoryMan' => $this->categoryMan, 'categoryWoman' => $this->categoryWoman, 'products' => $products_display_ready, 'banners' => $banners->image_path]);
    }
}
