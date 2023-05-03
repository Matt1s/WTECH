<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'price',
        'product_details_id',
        'size',
        'state',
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

  
}