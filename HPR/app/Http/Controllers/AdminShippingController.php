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

        
        return view('adminshippings', ['shippings' => $shippings]);
    }

    public function delete($id)
    {
        // remove material_id from product_details table
        /*$products = ProductDetails::where('material_id', $id)->get();
        foreach($products as $product)
        {
            // SET NULL
            $product->material_id = null;
            $product->save();
        }
        $material = Material::find($id);
        $material->delete();*/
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