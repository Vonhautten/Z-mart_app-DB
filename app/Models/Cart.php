<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'id_carts';
    protected $fillable = ['id_users', 'id_products', 'quantity'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_products');
    }
}
