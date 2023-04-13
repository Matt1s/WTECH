<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;

class CategoryController extends Controller
{
    public function index($categoryName)
    {
        echo $categoryName;

        $category = Category::where('name', ucfirst($categoryName))->first();

        echo $category;

        $product_details = ProductDetails::where('category_id', $category->id)->get();

        echo $product_details;
        echo '<h2>'.$product_details[0]->id.'</h2>';

        $products = Product::where('product_details_id', $product_details[0]->id)->get();

        echo $products;

    }
}

?>