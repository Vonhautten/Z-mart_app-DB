<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id_order_items';
    protected $fillable = ['id_orders', 'id_products', 'quantity', 'price'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_orders');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_products');
    }
}
