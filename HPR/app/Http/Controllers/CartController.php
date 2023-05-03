<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductDetails;



class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        // Retrieve the data from the request
        $productId = $request->input('productId');
        $quantity = $request->input('quantity');
        $size = $request->input('size');


        // echo "productId: ";
        // echo $productId;

        // echo " ";
        
        
        // echo "size: ";
        // echo $size;
        
        // echo " ";
        
        // echo "quantity: ";
        // echo $quantity;

        
        // get quantity from product with id = $productId
        $product = Product::where('id', $productId)->first();

        // echo " ";
        // echo "product quantity: ";
        // echo $product->quantity;

        if($product->quantity < $quantity){
            return response()->json(['success' => false, 'message' => 'Not enough products in stock']);
        }

        
        


        // Return a response (optional)
        return response()->json(['success' => true, 'message' => 'Item added to cart']);
    }
}
