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
        // echo $categoryName;

        $category = Category::where('id', ucfirst($categoryName))->first();

        // echo $category;

        $product_details = ProductDetails::where('category_id', $category->id)->get();

        // echo $product_details;

        $product_details_ids = array();

        for ($i=0; $i < count($product_details); $i++) { 
            array_push($product_details_ids, $product_details[$i]->id);
            // echo $product_details[$i]->id;
        }

       

        // $products = Product::whereIn('product_details_id', $product_details_ids)->get();

        // from product get first product of each product_details_id
        $products = array();
        for ($i=0; $i < count($product_details_ids); $i++) { 
                $product = Product::where('product_details_id', $product_details_ids[$i])->first();
                if($product == null) continue;
                array_push($products, $product);
                echo $product;
        }


        $products_display_ready = array();

        for ($i=0; $i < count($products); $i++) {
            $product_details = ProductDetails::where('id', $products[$i]->product_details_id)->first();
            $product = array(
                'id' => $products[$i]->product_details_id,
                'name' => $product_details->name,
                'description' => $product_details->description,
                'price' => $products[$i]->price,
                'image' => $products[$i]->gallery_id,
            );
            array_push($products_display_ready, $product);
        }


        return view('category', [
            'products' => $products_display_ready,
        ]);

    }

    public function search(Request $request){

        $product_details_by_name = ProductDetails::where('name', 'ILIKE', '%' . $request['query'] . '%')->get();

        $product_details_by_description = ProductDetails::where('description', 'ILIKE', '%' . $request['query'] . '%')->get();

        $product_details = array();

        for ($i=0; $i < count($product_details_by_name); $i++) { 
            array_push($product_details, $product_details_by_name[$i]);
        }

        for ($i=0; $i < count($product_details_by_description); $i++) { 
            if (in_array($product_details_by_description[$i], $product_details)) continue;
            array_push($product_details, $product_details_by_description[$i]);
        }

        echo count($product_details);

        $products = array();

        for ($i=0; $i < count($product_details); $i++) { 
                $product = Product::where('product_details_id', $product_details[$i]->id)->first();
                if($product == null) continue;
                array_push($products, $product);
        }
        
        echo count($products);

        $products_display_ready = array();

        for ($i=0; $i < count($products); $i++) {
            $product_details = ProductDetails::where('id', $products[$i]->product_details_id)->first();
            $product = array(
                'id' => $products[$i]->product_details_id,
                'name' => $product_details->name,
                'description' => $product_details->description,
                'price' => $products[$i]->price,
                'image' => $products[$i]->gallery_id,
            );
            array_push($products_display_ready, $product);
        }

        return view('category', [
            'products' => $products_display_ready,
        ]);
    }
}

?>