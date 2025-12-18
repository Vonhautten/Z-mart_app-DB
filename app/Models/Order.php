<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id_orders';
    protected $fillable = ['id_users', 'total_price', 'alamat_pengiriman', 'status'];
    protected $attributes = ['status' => 'menunggu pembayaran'];

    protected $casts = ['total_price' => 'float', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_orders');
    }

    public function items()
    {
        return $this->hasMany(\App\Models\OrderItem::class, 'id_orders');
    }
    

}
