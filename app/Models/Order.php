<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    
    public function items(){
        return $this->hasMany(OrderItem::class,'order_id');
    }
    // Order.php
    public function bayar(){
        return $this->hasOne(Pembayaran::class,'order_id');
    }
}
