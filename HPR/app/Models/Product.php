<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'price',
        'product_details_id',
        'material_id',
        'size',
        'state',
        'gallery_id',
        'quantity'
    ];

    protected $casts = [
        'price' => 'double',
        'size' => 'double',
        'state' => 'integer',
        'quantity' => 'integer'
    ];

    public function productDetails()
    {
        return $this->belongsTo(ProductDetails::class);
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