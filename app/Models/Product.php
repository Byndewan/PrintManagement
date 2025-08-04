<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'format', 'price', 'estimate_time', 'is_active'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
