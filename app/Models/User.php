<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_users';
    protected $primaryKey = 'id_users';

    protected $fillable = ['name', 'email', 'password', 'role', 'saldo'];

    protected $hidden = ['password'];

    public function carts()
    {
        return $this->hasMany(Cart::class, 'id_users');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'id_users');
    }
}

