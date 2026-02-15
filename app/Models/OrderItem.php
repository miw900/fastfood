<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use App\Models\Menu;
use App\Models\OrderItem;

class OrderItem extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function Order(){
        return $this->belongsTo(Order::class, 'order_id');
    }
    public function menu(){
        return $this->belongsTo(Menu::class, 'menu_id');
    }    
}
