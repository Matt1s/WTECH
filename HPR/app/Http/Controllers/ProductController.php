<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;

class ProductController extends Controller
{
    public function index($id)
    // public function index()
    {
        echo "produkty gotowe do wyswietlenia: ";
        echo $id;
        
        // get description from product_details with id = $id
        $product_details = ProductDetails::where('id', $id)->first();

        //get description 
        
    
        

        //get all products with product_details_id = $id
        $products = Product::where('product_details_id', $id)->get();

        echo "produkty: ";
        echo $products;

        $product_display = array();

        for ($i=0; $i < count($products); $i++) { 
            $product = array(
                'id' => $products[$i]->id,
                'price' => $products[$i]->price,
                'size' => $products[$i]->size,
                'quantity' => $products[$i]->quantity,
                'state' => $products[$i]->state,
            );
            array_push($product_display, $product);
        }



        return view('product',[
            'product_details' => $product_details,
            'products' => $product_display,
        ]);

    }
}

?>