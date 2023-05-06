<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipping;
use App\Models\Order;

class AdminShippingController extends Controller
{
    //
    public function getShippings()
    {

        $shippings = Shipping::all();

        
        return view('admin-shippings', ['shippings' => $shippings]);
    }

    public function delete($id)
    {
        // remove shipping_id from order table
        $orders = Order::where('shipping_id', $id)->get();
        foreach($orders as $order)
        {
            // SET NULL
            $order->shipping_id = null;
            $order->save();
        }
        $shipping = Shipping::find($id);
        $shipping->delete();
        return redirect('/admin/shippings');
    }

    public function add(Request $request)
    {
        $shipping = new Shipping();
        $shipping->name = $request->name;
        $shipping->price = $request->price;
        $shipping->save();
        return redirect('/admin/shippings');
    }
}