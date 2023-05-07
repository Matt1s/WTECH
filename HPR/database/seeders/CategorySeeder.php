<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Create root categories
        $menCategory = Category::create(['name' => 'Men']);
        $womenCategory = Category::create(['name' => 'Women']);

        // Create subcategories for Men category
        Category::create([
            'name' => 'Watches',
            'parent_category_id' => $menCategory->id,
        ]);
        Category::create([
            'name' => 'Chains',
            'parent_category_id' => $menCategory->id,
        ]);
        Category::create([
            'name' => 'Rings',
            'parent_category_id' => $menCategory->id,
        ]);
        Category::create([
            'name' => 'Wallets',
            'parent_category_id' => $menCategory->id,
        ]);

        // Create subcategories for Women category
        Category::create([
            'name' => 'Earrings',
            'parent_category_id' => $womenCategory->id,
        ]);
        Category::create([
            'name' => 'Bracelets',
            'parent_category_id' => $womenCategory->id,
        ]);
        Category::create([
            'name' => 'Necklaces',
            'parent_category_id' => $womenCategory->id,
        ]);
        Category::create([
            'name' => 'Peircings',
            'parent_category_id' => $womenCategory->id,
        ]);
    }
}


?>