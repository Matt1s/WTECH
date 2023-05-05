<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\ProductDetails;

class AdminBrandController extends Controller
{
    //
    public function getBrands()
    {

        $brands = Brand::all();

        
        return view('admin-brands', ['brands' => $brands]);
    }

    public function delete($id)
    {
        $products = ProductDetails::where('brand_id', $id)->get();
        foreach($products as $product)
        {
            // SET NULL
            $product->brand_id = null;
            $product->save();
        }
        $brand = Brand::find($id);
        $brand->delete();
        return redirect('/admin/brands');
    }

    public function add(Request $request)
    {
        $brand = new Brand();
        $brand->name = $request->name;
        $brand->save();
        return redirect('/admin/brands');
    }
}