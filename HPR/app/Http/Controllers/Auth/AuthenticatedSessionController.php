<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use App\Models\OrderProduct;
use App\Models\Order;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {       
        return view('auth.login');
    }
    
    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        
        $request->authenticate();

        $request->session()->regenerate();

        $data = $request['cart'];
        $cart = json_decode($data);

        if(count($cart) == 0){
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        
        $products = array();
        $ordered_products_details = array();
        $ordered_products_info = array();

        for ($i=0; $i < count($cart); $i++) { 
            $product = $cart[$i][1];
            $product_details = $cart[$i][2];
            $quantity = [
                "quantity" => $cart[$i][3]
            ];
            
            array_push($products, $product);
            array_push($ordered_products_details, $product_details);
            array_push($ordered_products_info, $quantity);       
        }


        

        $user_id = auth()->user()->id;
        $my_orders = Order::where('user_id', $user_id)->where('state', 0)->get();

        if(count($my_orders) > 0){
            $my_orders = $my_orders[0];
            $ordered_products = OrderProduct::where('order_id', $my_orders->id)->get();
            foreach($ordered_products as $ordered_product){
                $ordered_product->delete();
            }
            $my_orders->delete();
        }

        // create new order
        $order = new Order();
        $order->user_id = auth()->user()->id;
        $order->shipping_id = 1;
        $order->payment_method_id = 1;
        $order->state = 0;
        $order->name = "name";
        $order->lastname = "surname";
        $order->address_id = 1;
        $order->phone_number = 1233456789;
        $order->email = "email";
        $order->save();

        
        for ($i=0; $i < count($cart); $i++) { 
            $product = $products[$i];
            $quantity = $ordered_products_info[$i]['quantity'];

            $order_product = new OrderProduct();
            $order_product->order_id = $order->id;
            $order_product->product_id = $product->id;
            $order_product->quantity = $quantity;
            $order_product->save();

        }


     
        return redirect()->intended(RouteServiceProvider::HOME );
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
