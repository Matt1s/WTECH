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

        $category = Category::where('id', ucfirst($categoryName))->first();

        echo $category;

        $product_details = ProductDetails::where('category_id', $category->id)->get();

        echo $product_details;

        $product_details_ids = array();

        for ($i=0; $i < count($product_details); $i++) { 
            array_push($product_details_ids, $product_details[$i]->id);
        }

        $products = Product::whereIn('product_details_id', $product_details_ids)->get();

        echo "produkty: ";
        echo $products;

        $products_display_ready = array();

        for ($i=0; $i < count($products); $i++) { 
            $product_details = ProductDetails::where('id', $products[$i]->product_details_id)->first();
            $product = array(
                'id' => $products[$i]->id,
                'name' => $product_details->name,
                'description' => $product_details->description,
                'price' => $products[$i]->price,
                'image' => $products[$i]->image,
            );
            array_push($products_display_ready, $product);
        }

        echo "produkty gotowe do wyswietlenia: ";
        print_r( $products_display_ready);

        return view('category', [
            'products' => $products_display_ready,
        ]);

    }
}

?>