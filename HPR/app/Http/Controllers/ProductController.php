<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;

class ProductController extends Controller
{
    public function index($product_details_id)
    // public function index()
    {
         // get description from product_details with id = $id
        $product_details = ProductDetails::where('id', $product_details_id)->first();


        
        //get all products with product_details_id = $id
        $products = Product::where('product_details_id', $product_details_id)->orderBy('size')->get();

        $prices = array();
        $sizes = array();
        $quantities = array();
        $states = array();

        $products_display = array();


        for ($i=0; $i < count($products); $i++) { 

            $gallery = ProductDetails::where('id', $products[$i]->product_details_id)->first()->gallery;
            // split image_path string into array
            $image_paths = $gallery->image_path;
            $product = array(
                'id' => $products[$i]->id,
                'price' => $products[$i]->price,
                'size' => $products[$i]->size,
                'quantity' => $products[$i]->quantity,
                'state' => $products[$i]->state,
            );

            array_push($products_display, $product);

            // array_push($prices, $products[$i]->price);
            // array_push($sizes, $products[$i]->size);
            // array_push($quantities, $products[$i]->quantity);
            // array_push($states, $products[$i]->state);
        }

        return view('product',
        [
            'product_details' => $product_details,
            'products' => $products_display,
            'images' => $image_paths,
            // 'prices' => $prices,
            // 'sizes' => $sizes,
            // 'quantities' => $quantities,
            // 'states' => $states,
            
        ]);
    }

    
}

?>