<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $hidden = [
        'created_at',
        'updated_at'
    ]; 
    protected $fillable = [
        'total_price',
        'status',
        'date'
    ];

    protected static function booted()
    {
        static::creating(function ($order) {
            $now = Carbon::now();

            if ($now->hour < 6) {
                $order->date = $now->subDay()->toDateString();
            } else {
                $order->date = $now->toDateString();
            }
        });
    }

    public function menus()
    {
        return $this->belongsToMany(MenuItem::class, 'menu_order', 'order_id', 'menu_id')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
}
