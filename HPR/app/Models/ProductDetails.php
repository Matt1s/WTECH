<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDetails extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category_id',
        'brand_id',
        'material_id',
          'gallery_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
      public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }
}

?>