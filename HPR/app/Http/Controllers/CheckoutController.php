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

        $queryString = request()->query();

        // print_r ($queryString['data']);

        $data =json_decode($queryString['data']);

        if(!auth()->check())
        {   
            $shippings = Shipping::all();
            $payments = Payment::all();
            return view('checkout',[
            'shippings' => $shippings,
            'payments' => $payments,
            'price_not_dph' => $data->price_not_dph,
            'dph' => $data->dph,
            'total_price' => $data->total_price]);

        }

        
        $user_id = 1;

        //get user 
        $user = User::where('id', $user_id)->first();

        echo $user;

       
        $my_orders = Order::where('user_id', $user_id)->where('state', 0)->get();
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

    public function save(){
        return redirect('/thankyou');
    }


}


