<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Material;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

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

        $materials = Material::all();
        $brands = Brand::all();
        $categories = Category::all();
        // remove Men and Women from categories
        $categories = $categories->filter(function ($value, $key) {
            return $value->id != 1 && $value->id != 2;
        });


        return view('admin-products', ['products' => $display_products, 'materials' => $materials, 'brands' => $brands, 'categories' => $categories]);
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
        // remove images from storage
        $gallery = ProductDetails::where('id', $product_details->id)->first()->gallery;
        $image_paths = $gallery->image_path;
        print_r($image_paths);
        foreach ($image_paths as $image_path) {
            Storage::delete('public/products/' . basename($image_path));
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
        $categories = $categories->filter(function ($value, $key) {
            return $value->id != 1 && $value->id != 2;
        });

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

    public function add(Request $request)
    {
        $product_details = new ProductDetails();

        $product_details->name = $request->name;
        $product_details->description = $request->description;
        $product_details->material_id = $request->material;
        $product_details->brand_id = $request->brand;
        $product_details->category_id = $request->category;
        
        $gallery = new Gallery();
        
        // gallery images
        $gallery->image_path = ['https://via.placeholder.com/300x300'];

        $gallery->save();
        $product_details->gallery_id = $gallery->id;


        // update product_details
        $product_details->save();

        return redirect('/admin/products?added=true');
    }

    public function addGallery(Request $request, $id)
    {
        
        $gallery = ProductDetails::find($id)->gallery;

        $urls = [];

        foreach ($request->file('images') as $image) {
            $path = $image->store('public/products');
            // server path
            $url = Storage::url($path);
            array_push($urls, $url);
        }


        
        $gallery->image_path = array_merge($gallery->image_path, $urls);
        print_r($gallery->image_path);
        $gallery->save();
    

        return redirect('/admin/product/' . $id . '/edit?saved=true');
    }

    public function removeImage($id, $index)
    {
        $gallery = ProductDetails::find($id)->gallery;
        $images = $gallery->image_path;
        $url = $images[$index];
        Storage::delete('public/products/' . basename($url));
        // remove image from array but start indexing from 0
        unset($images[$index]);

        $new_image_path = [];
        foreach ($images as $image) {
            array_push($new_image_path, $image);
        }

        
        $gallery->image_path = $new_image_path;
        $gallery->save();


        return redirect('/admin/product/' . $id . '/edit?saved=true');
    }

}
