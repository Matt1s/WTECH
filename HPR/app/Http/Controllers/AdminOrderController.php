<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Shipping;
use App\Models\Payment;


class AdminOrderController extends Controller
{
    public function getOrders(){
        $orders = Order::all();

        foreach($orders as $order){
            $order->products = OrderProduct::where('order_id', $order->id)->get();
        }

        $shippings = Shipping::all();
        $payments = Payment::all();




        return view('admin-orders', ['orders' => $orders, 'shippings' => $shippings, 'payments' => $payments]);
    }

    public function deleteOrder($id){
        $order = Order::find($id);

        $order_products = OrderProduct::where('order_id', $id)->get();

        foreach($order_products as $order_product){
            $order_product->delete();
        }
        $order->delete();

        return redirect()->back();
    }

    public function editOrder($id){
        $order = Order::find($id);

        $order->email = request()->email;
        $order->phone_number = request()->phone_number;
        $order->name = request()->name;
        $order->lastname = request()->lastname;
        $order->shipping_id = request()->shipping;
        $order->payment_method_id = request()->payment;
        $order->state = request()->state;

        $order->save();

        return redirect()->back();
    }
}
