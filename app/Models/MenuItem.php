<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $hidden = [
        'pivot',
        'created_at',
        'updated_at'
    ];
    protected $fillable = [
        'name',
        'price',
        'category',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'menu_order')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}
