<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'status',
        'payment_status',
        'shipping_address',
        'phone',
        'email',
        'customer_name',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    
    public function getFormattedTotalAttribute()
    {
        return number_format(floatval($this->total_amount), 0, ',', ' ') . ' RUB';
    }

    
    public static function generateOrderNumber()
    {
        return 'CHAOS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}