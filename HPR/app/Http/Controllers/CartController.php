<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\OrderProduct;
use App\Models\Order;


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

        $product_details = ProductDetails::where('id', $product->product_details_id)->first();

        // echo " ";
        // echo "product quantity: ";
        // echo $product->quantity;

        if($product->quantity < $quantity){
            return response()->json(['success' => false, 'message' => 'Not enough products in stock']);
        }

        echo "AHHHHHOOOOJ";
        //create new order 
        $order = new Order();
        $order->user_id = 1;
        $order->shipping_id = 1;
        $order->payment_method_id = 1;
        $order->state = 1;
        $order->name = "name";
        $order->lastname = "surname";
        $order->address_id = 1;
        $order->phone_number = 123456789;
        $order->email = "email";
        $order->save();

        
  

        //create new ordered_product
        $ordered_product = new OrderProduct();   
        $ordered_product->order_id = $order->id;
        $ordered_product->product_id = $productId;
        $ordered_product->quantity = $quantity;
        $ordered_product->save();
        // try {
            
        // } catch (\Throwable $th) {
        //     //throw $th;
        //     echo " ";
        //     echo "error: ";
        //     echo $th;
        // }

     

    
        
        // Return a response (optional)
        return response()->json(['success' => true, 'message' => 'Item added to cart',
        // "order" => $order,
        // "ordered_product" => $ordered_product,
    ]);
    }
}
