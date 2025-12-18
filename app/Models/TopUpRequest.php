<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopUpRequest extends Model
{
    protected $table = 'topup_requests'; // ini penting
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

}
