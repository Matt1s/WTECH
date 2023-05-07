<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\OrderProduct;
use App\Models\Order;
use App\Models\User;
use App\Models\Address;
use App\Models\Payment;
use App\Models\Shipping;


class CheckoutController extends Controller
{
    public function index()
    {    

        
        if(!auth()->check())
        {   
            $queryString = request()->query();
    
            // print_r ($queryString['data']);
    
            $data =json_decode($queryString['data']);
            $shippings = Shipping::all();
            $payments = Payment::all();
            return view('checkout',[
            'shippings' => $shippings,
            'payments' => $payments,
            'price_not_dph' => $data->price_not_dph,
            'dph' => $data->dph,
            'total_price' => $data->total_price]);

        }

        
        $user_id = auth()->user()->id;

        //get user 
        $user = User::where('id', $user_id)->first();

        echo $user;

       
        $my_orders = Order::where('user_id', $user_id)->where('state', 0)->get();

        if(count($my_orders) == 0){
            return redirect('/');
            
        }


        $my_orders = $my_orders[0];

        $ordered_products = OrderProduct::where('order_id', $my_orders->id)->get();

        $total_price = 0;

          for ($i=0; $i < count($ordered_products); $i++) { 
            $product = Product::where('id', $ordered_products[$i]->product_id)->first();
            $product_details = ProductDetails::where('id', $product->product_details_id)->first();

            $total_price = $total_price + $product->price * $ordered_products[$i]->quantity;
        }

        echo $ordered_products;

        $price_not_dph = number_format($total_price * 0.8,2);
        $dph = number_format($total_price * 0.2,2);


        if ($user->address_id == null){
            $address = null;
        }
        else{
            $address = Address::where('id', $user->address_id)->first();
        }

        echo $address;

        $shippings = Shipping::all();
        $payments = Payment::all();


        return view('checkout',
        [
            'user' => $user,
            'price_not_dph' => $price_not_dph,
            'dph' => $dph,
            'total_price' => $total_price,
            'address' => $address,
            'shippings' => $shippings,
            'payments' => $payments,

        ]);
    }

    public function save(Request $request){


        if(auth()->check())
        {

            $my_orders = Order::where('user_id', auth()->user()->id)->where('state', 0)->get();
            $my_orders = $my_orders[0];
        }

        else{
        $my_orders = new Order();
        $my_orders->user_id = null;
        $my_orders->state = 0;
        
        }

        $my_orders->name = $request->input('fname');
        $my_orders->lastname = $request->input('lname');
        $my_orders->phone_number = $request->input('tel');
        $my_orders->email = $request->input('email');

        $my_orders->payment_method_id = $request->input('payment');
        $my_orders->shipping_id = $request->input('shipping');

        $address = new Address();
        $address->street = $request->input('street');
        $address->town = $request->input('city');
        $address->postcode = $request->input('psc');
        $address->country = $request->input('country');
        $address->number = $request->input('number');
        $address->save();

        $my_orders->address_id = $address->id;

        
        $my_orders->state = 1;
        $my_orders->save();

        if(!auth()->check())
        {
            $cart = $request->cart;
            // print_r($cart);
            for ($i=0; $i < count($cart); $i++) { 
                $product = $cart[$i][1];
                $order_product = new OrderProduct();
                $order_product->order_id = $my_orders->id;
                $order_product->product_id = $product['id'];
                $order_product->quantity = $cart[$i][3];
                $order_product->save();
                     
            }
           
        }

        $order_products = OrderProduct::where('order_id', $my_orders->id)->get();

        foreach ($order_products as $order_product) {
            $product = Product::where('id', $order_product->product_id)->first();
            $product->quantity = $product->quantity - $order_product->quantity;
            $product->save();
        }

        return redirect('/thankyou');
    }


}


