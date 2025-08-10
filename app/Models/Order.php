<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_price',
        'date'
    ];

    public function menus()
    {
        return $this->belongsToMany(MenuItem::class, 'menu_order')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}
