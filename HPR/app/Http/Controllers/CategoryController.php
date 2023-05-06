<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;

class CategoryController extends Controller
{
    public function index($categoryName, Request $request)
    {
        // echo $categoryName;

        $category = Category::where('id', ucfirst($categoryName))->first();

        // echo $category;
        $product_details_ids = array();

        if (isset($request['brand']) && isset($request['material'])){
            $brands = explode(",", $request['brand']);
            $materials = explode(",", $request['material']);

            $brand_ids = array();
            for ($i = 0; $i < count($brands); $i++) {
                $brand = Brand::where('name', $brands[$i])->first();
                array_push($brand_ids, $brand->id);
            }


            $material_ids = array();
            for ($i = 0; $i < count($materials); $i++) {
                $material = Material::where('name', $materials[$i])->first();
                array_push($material_ids, $material->id);
            }

            // find product_details_id by brand_id and material_id
            $product_details = ProductDetails::where('category_id', $category->id)->whereIn('brand_id', $brand_ids)->whereIn('material_id', $material_ids)->get();

            for ($i = 0; $i < count($product_details); $i++) {
                array_push($product_details_ids, $product_details[$i]->id);
            }
        }

        else if (isset($request['brand'])){
            $brands = explode(",", $request['brand']);
            print_r($brands);

            // find category ID by name
            $brand_ids = array();
            for ($i = 0; $i < count($brands); $i++) {
                $brand = Brand::where('name', $brands[$i])->first();
                array_push($brand_ids, $brand->id);
            }

            $product_details = ProductDetails::where('category_id', $category->id)->whereIn('brand_id', $brand_ids)->get();

            for ($i = 0; $i < count($product_details); $i++) {
                array_push($product_details_ids, $product_details[$i]->id);
            }

        }

        // filter products by material
        else if (isset($request['material'])) {

            // split by comma
            $materials = explode(",", $request['material']);
            print_r($materials);

            // find category ID by name
            $material_ids = array();
            for ($i = 0; $i < count($materials); $i++) {
                $material = Material::where('name', $materials[$i])->first();
                array_push($material_ids, $material->id);
            }

            $product_details = ProductDetails::where('category_id', $category->id)->whereIn('material_id', $material_ids)->get();

            for ($i = 0; $i < count($product_details); $i++) {
                array_push($product_details_ids, $product_details[$i]->id);
            }
        }

        else{
            $product_details = ProductDetails::where('category_id', $category->id)->get();

            $product_details_ids = array();

            for ($i = 0; $i < count($product_details); $i++) {
                array_push($product_details_ids, $product_details[$i]->id);
            }
        }


        // from product get first product of each product_details_id
        $products = array();

        if (isset($_GET['page'])) {
            $page = $_GET['page'];
        } else {
            $page = 1;
        }

        for ($i = 0; $i < count($product_details_ids); $i++) {
            $product = Product::where('product_details_id', $product_details_ids[$i])->first();

            if ($product == null) {
                continue;
            }

            array_push($products, $product);
        }

        $per_page = 8;

        // $products = Product::whereIn('product_details_id', $product_details_ids)->paginate($per_page, ['*'], 'page', $page);

        // sort products by price
        if (isset($_GET['order'])) {
            if ($_GET['order'] == "cheapest") {
                usort($products, function ($a, $b) {
                    return $a->price <=> $b->price;
                });
            } else if ($_GET['order'] == "most-expensive") {
                usort($products, function ($a, $b) {
                    return $b->price <=> $a->price;
                });
            }
        }


        // TODO: sort by POPULARITY, NEWEST


        // TODO: Merge this with the code above, where category is being selected
        $products_display_ready = array();


        for ($i = 0; $i < count($products); $i++) {
            $product_details = ProductDetails::where('id', $products[$i]->product_details_id)->first();
            $product = array(
                'id' => $products[$i]->product_details_id,
                'name' => $product_details->name,
                'description' => $product_details->description,
                'price' => $products[$i]->price,
                'image' => $products[$i]->gallery_id,
            );
            array_push($products_display_ready, $product);
        }

        // Get minimum price from products, that matches the category_id in table product_details
        $min_price = Product::whereIn('product_details_id', $product_details_ids)->min('price');
        // echo "Min price: " . $min_price;

        $max_price = Product::whereIn('product_details_id', $product_details_ids)->max('price');
        // echo "Max price: " . $max_price;

        // Find all Material, select only name, unique
        $materials = Material::all()->pluck('name')->unique();

        // echo $materials;

        // Find all Brands, select only name
        $brands = Brand::all()->pluck('name')->unique();


        // Find all Product.sizes, match by connecting table product_details and category, find min sizes and max sizes
        $min_size = Product::whereIn('product_details_id', $product_details_ids)->min('size');
        $max_size = Product::whereIn('product_details_id', $product_details_ids)->max('size');

        // echo "<br>";
        // echo $min_size;
        // echo "<br>";
        // echo $max_size;
        // echo "<br>";

        return view('category', [
            'category' => $category,
            'products' => $products_display_ready,
            'min_price' => $min_price,
            'max_price' => $max_price,
            'materials' => $materials,
            'brands' => $brands,
            'min_size' => $min_size,
            'max_size' => $max_size,
            'pages' => ceil(count($product_details_ids) / $per_page),
            'page' => $page,
        ]);


    }

    public function search(Request $request)
    {

        $product_details_by_name = ProductDetails::where('name', 'ILIKE', '%' . $request['query'] . '%')->get();

        $product_details_by_description = ProductDetails::where('description', 'ILIKE', '%' . $request['query'] . '%')->get();

        $product_details = array();

        for ($i = 0; $i < count($product_details_by_name); $i++) {
            array_push($product_details, $product_details_by_name[$i]);
        }

        for ($i = 0; $i < count($product_details_by_description); $i++) {
            if (in_array($product_details_by_description[$i], $product_details))
                continue;
            array_push($product_details, $product_details_by_description[$i]);
        }

        echo count($product_details);

        $products = array();

        for ($i = 0; $i < count($product_details); $i++) {
            $product = Product::where('product_details_id', $product_details[$i]->id)->first();
            if ($product == null)
                continue;
            array_push($products, $product);
        }

        echo count($products);

        $products_display_ready = array();

        for ($i = 0; $i < count($products); $i++) {
            $product_details = ProductDetails::where('id', $products[$i]->product_details_id)->first();
            $product = array(
                'id' => $products[$i]->product_details_id,
                'name' => $product_details->name,
                'description' => $product_details->description,
                'price' => $products[$i]->price,
                'image' => $products[$i]->gallery_id,
            );
            array_push($products_display_ready, $product);
        }

        return view('category', [
            'products' => $products_display_ready,
        ]);
    }
}

?>