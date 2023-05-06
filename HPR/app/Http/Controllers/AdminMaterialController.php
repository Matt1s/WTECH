<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\ProductDetails;

class AdminMaterialController extends Controller
{
    //
    public function getMaterials()
    {

        $materials = Material::all();

        
        return view('admin-materials', ['materials' => $materials]);
    }

    public function delete($id)
    {
        // remove material_id from product_details table
        $products = ProductDetails::where('material_id', $id)->get();
        foreach($products as $product)
        {
            // SET NULL
            $product->material_id = null;
            $product->save();
        }
        $material = Material::find($id);
        $material->delete();
        return redirect('/admin/materials');
    }

    public function add(Request $request)
    {
        $material = new Material();
        $material->name = $request->name;
        $material->save();
        return redirect('/admin/materials');
    }
}