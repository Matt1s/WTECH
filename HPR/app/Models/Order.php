<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [

            'user_id',
            'shipping_id',
            'address_id',
            'state',
            'payment_method_id',
            'name',
            'lastname',
            'email',
            'phone_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order_product()
    {
        return $this->hasMany(OrderProduct::class); 
    }



}
