<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductDetails;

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
}
