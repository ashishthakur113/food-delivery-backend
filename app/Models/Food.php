<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Cart;


class Food extends Model
{
    protected $table = 'foods';

    protected $fillable = [
        'user_id',
        'name',
        'image',
        'price',
        'description',
        'category',
        'type',
    ];

    public function user(){
        return $this ->belongsTo(User::class);
    }
    
    public function carts(){
        return $this ->hasMany(Cart::class);
    }
}
