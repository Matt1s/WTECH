<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\OrderProduct;
use App\Models\Order;
use App\Models\Gallery;



class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        // Retrieve the data from the request
        $productId = $request->input('productId');
        $quantity = $request->input('quantity');
        $size = $request->input('size');

        
        // get quantity from product with id = $productId
        $product = Product::where('id', $productId)->first();

        $product_details = ProductDetails::where('id', $product->product_details_id)->first();

        if($product->quantity < $quantity){
            return response()->json(['success' => false, 'message' => 'Not enough products in stock']);
        }


        if(!auth()->check())
            {
             return response()->json(['success' => true, 'message' => 'Item added to cart',
                'product' => $product,
                'product_details' => $product_details,
            ]);  
            }




        $my_orders = Order::where('user_id', auth()->user()->id)->where('state', 0)->get();

        if(count($my_orders) == 0){
            //create new order 
            $order = new Order();
        $order->user_id = auth()->user()->id;
        $order->shipping_id = 1;
        $order->payment_method_id = 1;
        $order->state = 0;
        $order->name = "name";
        $order->lastname = "surname";
        $order->address_id = 1;
        $order->phone_number = 123456789;
        $order->email = "email";
        $order->save();

        }else{
            $order = $my_orders[0];
        }

        
        //find productid in order products
        $ordered_products = OrderProduct::where('order_id', $order->id)->where('product_id', $productId)->get();
        

        // edit this so it will be in $ordered_products for each product
        foreach($ordered_products as $ordered_product){
            $gallery = Gallery::where('product_details_id', $product->product_details_id)->get();
            $image_path = $gallery[0]->image_path;
            echo $image_path."<br>";
            $ordered_product->image_path = $image_path;
            $ordered_product->save();
        }
        
        // find image_path[0] from product_details with id = $productId

        // add this to $ordered_products to each product
        



        
        
        if(count($ordered_products) > 0){
            //update quantity
            $ordered_product = $ordered_products[0];
            $ordered_product->quantity = $ordered_product->quantity + $quantity;
            $ordered_product->save();
        }else{
            //create new ordered_product
            $ordered_product = new OrderProduct();   
            $ordered_product->order_id = $order->id;
            $ordered_product->product_id = $productId;
            $ordered_product->quantity = $quantity;
            $ordered_product->save();
        }

   
        // Return a response (optional)
        return response()->json(['success' => true, 'message' => 'Item added to cart',]);
    }


    public function getCart()
    {
        // echo "getCart";

        
        
        if(!auth()->check())
        {
            //get query string from url
            $queryString = request()->query();
    
            $data =json_decode($queryString['data']);
            return view('cart',
            [
                'ordered_products_info' => $data->ordered_products_info,
                'products' => $data->products,
                'ordered_products_details' => $data->ordered_products_details,
            'price_not_dph' => $data->price_not_dph,
            'dph' => $data->dph,
            'total_price' => $data->total_price
            
        ]);
        }
    

        
        

        $userID = auth()->user()->id;

        $my_orders = Order::where('user_id', $userID)->where('state', 0)->get();

        if(count($my_orders) == 0){
            return view('cart',
            [
                'ordered_products_info' => array(),
                'products' => array(),
                'ordered_products_details' => array(),
                'price_not_dph' => "",
                'dph' => "",
                'total_price' => ""
    
            ]);
        }


        $my_orders = $my_orders[0];

        $ordered_products = OrderProduct::where('order_id', $my_orders->id)->orderBy('id')->get();

        $ordered_products_details = array();
        $products = array();

        $total_price = 0;

        for ($i=0; $i < count($ordered_products); $i++) { 
            $product = Product::where('id', $ordered_products[$i]->product_id)->first();
            $product_details = ProductDetails::where('id', $product->product_details_id)->first();
            
            $total_price = $total_price + $product->price * $ordered_products[$i]->quantity;

            array_push($products, $product);
            array_push($ordered_products_details, $product_details);
            // echo "PRODUCT and DETAILS:  ";

            // echo $product;
            // echo $product_details;
        }
        
     
        
        $price_not_dph = number_format($total_price * 0.8,2);
        $dph = number_format($total_price * 0.2,2);

        return view('cart',
        [
            'ordered_products_info' => $ordered_products,
            'products' => $products,
            'ordered_products_details' => $ordered_products_details,
            'price_not_dph' => $price_not_dph,
            'dph' => $dph,
            'total_price' => $total_price

        ]);
    
        
    }


    public function getCartGuest(Request $request)
    {

        // parse json request data
        $cart = $request->cart;
        
        $products = array();
        $ordered_products_details = array();
        $ordered_products_info = array();

        $total_price = 0;

        for ($i=0; $i < count($cart); $i++) { 
            $product = $cart[$i][1];
            $product_details = $cart[$i][2];
            $quantity = [
                "quantity" => $cart[$i][3]
            ];
            

            $total_price = $total_price + $product["price"] * $quantity["quantity"];

            array_push($products, $product);
            array_push($ordered_products_details, $product_details);
            array_push($ordered_products_info, $quantity);
            
           

            
        }

        $price_not_dph = number_format($total_price * 0.8,2);
        $dph = number_format($total_price * 0.2,2);


        return response()->json
        ([
            'ordered_products_info' => $ordered_products_info,
            'products' => $products,
            'ordered_products_details' => $ordered_products_details,
            'price_not_dph' => $price_not_dph,
            'dph' => $dph,
            'total_price' => $total_price]
        );

    }
    

    public function deleteFromCart(Request $request)
    {
        // Retrieve the data from the request
        $productId = $request->input('productId');
     
        // get quantity from product with id = $productId
        $product = Product::where('id', $productId)->first();


        // if(!auth()->check())
        // {
        //     return response()->json(['success' => true, 'message' => 'Item deleted from cart',
        //     'product' => $product,
        //     'product_details' => $product_details,
        // ]);  
        // }

        $my_orders = Order::where('user_id', auth()->user()->id)->where('state', 0)->get();

        if(count($my_orders) == 0){
            return response()->json(['success' => false, 'message' => 'Item not found in cart']);
        }

        $my_orders = $my_orders[0];

        $ordered_products = OrderProduct::where('order_id', $my_orders->id)->where('product_id', $productId)->get();

        if(count($ordered_products) == 0){
            return response()->json(['success' => false, 'message' => 'Item not found in cart']);
        }

        $ordered_product = $ordered_products[0];

        $ordered_product->delete();

        
        return response()->json(['success' => true, 'message' => 'Item deleted from cart']);
    }

    public function updateCart(Request $request)
    {
        // Retrieve the data from the request
        $productId = $request->input('productId');
        $quantity = $request->input('quantity');

     
        // get quantity from product with id = $productId
        $product = Product::where('id', $productId)->first();

        if($product->quantity < $quantity){
            return response()->json(['success' => false, 'message' => 'Not enough products in stock']);
        }

        if(!auth()->check())
        {
            return response()->json(['success' => true, 'message' => 'Item updated in cart']);  
        }

        $my_orders = Order::where('user_id', auth()->user()->id)->where('state', 0)->get();

        if(count($my_orders) == 0){
            return response()->json(['success' => false, 'message' => 'Item not found in cart']);
        }

        $my_orders = $my_orders[0];

        $ordered_products = OrderProduct::where('order_id', $my_orders->id)->where('product_id', $productId)->get();

        if(count($ordered_products) == 0){
            return response()->json(['success' => false, 'message' => 'Item not found in cart']);
        }

        $ordered_product = $ordered_products[0];

        $ordered_product->quantity = $quantity;
        $ordered_product->save();

        
        return response()->json(['success' => true, 'message' => 'Item updated in cart']);
    }


}


