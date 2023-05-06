<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Material;
use App\Models\Brand;
use App\Models\Category;


class AdminProductController extends Controller
{
    public function getProducts()
    {
        $products_details = ProductDetails::all();

        $display_products = [];

        foreach ($products_details as $product_detail) {
            // find products, where product.product_details_id = product_details.id
            $product = Product::where('product_details_id', $product_detail->id)->get();
            $product_detail->products = $product;
            array_push($display_products, $product_detail);
        }


        return view('admin-products', ['products' => $display_products]);
    }

    public function delete($id)
    {
        $product_details = ProductDetails::find($id);

        // delete products, where product.product_details_id = product_details.id
        $products = Product::where('product_details_id', $product_details?->id)->get();
        // delete all products

        foreach ($products as $product) {
            $product->delete();
        }
        $product_details->delete();

        return redirect('/admin/products');
    }

    public function edit($id)
    {
        $product_details = ProductDetails::find($id);
        $variations = Product::where('product_details_id', $product_details?->id)->get();
        $product_details->variations = $variations;

        $materials = Material::all();
        $brands = Brand::all();
        $categories = Category::all();

        return view('admin-product-edit', ['product' => $product_details, 'materials' => $materials, 'brands' => $brands, 'categories' => $categories]);
    }

    public function save(Request $request, $id)
    {
        $product_details = ProductDetails::find($id);

        $product_details->name = $request->name;
        $product_details->description = $request->description;
        $product_details->material_id = $request->material;
        $product_details->brand_id = $request->brand;
        $product_details->category_id = $request->category;

        // update product_details
        $product_details->save();

        return redirect('/admin/product/' . $id . '/edit?saved=true');
    }

    public function saveVariation(Request $request, $id)
    {

        $product_details_id = ProductDetails::find($id)->id;
        $product = Product::find($id);

        $product->size = $request->size;
        $product->price = $request->price;
        $product->quantity = $request->quantity;

        // update product_details
        $product->save();

        return redirect('/admin/product/' . $product_details_id . '/edit?saved=true');
    }

    public function deleteVariation($id)
    {
        $product_details_id = Product::find($id)->product_details_id;
        $product = Product::find($id);
        $product->delete();

        return redirect('/admin/product/' . $product_details_id . '/edit?removed=true');
    }

    public function addVariation(Request $request, $id)
    {

        $product = new Product();
        $product->product_details_id = $id;
        $product->size = $request->size;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->state = 1;

        // update product_details
        $product->save();

        echo $id;

        return redirect('/admin/product/' . $id . '/edit?added=true');
    }

}
