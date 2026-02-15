<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\OrderItem;

class menu extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function Orderitem(){
        return $this->hasMany(OrderItem::class);
    }
}


