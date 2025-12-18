<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_products';
    protected $fillable = ['name', 'description', 'price', 'stock', 'image', 'id_categories'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_categories');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'id_products');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_products');
    }
}
