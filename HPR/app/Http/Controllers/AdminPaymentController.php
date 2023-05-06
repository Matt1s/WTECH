<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Order;

class AdminPaymentController extends Controller
{
    //
    public function getPayments()
    {

        $payments = Payment::all();

        
        return view('admin-payments', ['payments' => $payments]);
    }

    public function delete($id)
    {
        // remove shipping_id from order table
        $orders = Order::where('payment_id', $id)->get();
        foreach($orders as $order)
        {
            // SET NULL
            $order->payment_id = null;
            $order->save();
        }
        $payment = Payment::find($id);
        $payment->delete();
        return redirect('/admin/payments');
    }

    public function add(Request $request)
    {
        $payment = new Payment();
        $payment->name = $request->name;
        $payment->price = $request->price;
        $payment->save();
        return redirect('/admin/payments');
    }
}