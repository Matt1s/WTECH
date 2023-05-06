<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductDetails;

class AdminCategoryController extends Controller
{
    //
    public function getCategories()
    {

        // find categories with no parent_category_id first, then find their children
        $categories = [];
        $categoriesParents = Category::where('parent_category_id', null)->get();
        foreach($categoriesParents as $parent)
        {
            array_push($categories, $parent);
            $children = Category::where('parent_category_id', $parent->id)->get();
            foreach($children as $child)
            {
                array_push($categories, $child);
            }
        }
        return view('admin-categories', ['categories' => $categories]);
    }

    public function delete($id)
    {
        // remove category_id from product_details table
        $products = ProductDetails::where('category_id', $id)->get();
        foreach($products as $product)
        {
            // SET NULL
            $product->category_id = null;
            $product->save();
        }
        $category = Category::find($id);
        $category->delete();
        return redirect('/admin/categories');
    }

    public function add(Request $request)
    {
        $category = new Category();
        $category->name = $request->name;
        $category->parent_category_id = $request->parent_category_id;
        $category->save();
        return redirect('/admin/categories');
    }
}