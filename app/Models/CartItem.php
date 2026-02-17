<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'selected_size',
        'selected_color',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    
    public function getTotalAttribute()
    {
        return $this->product->price * $this->quantity;
    }

    
    public function getFormattedTotalAttribute()
    {
        return number_format($this->total, 0, ',', ' ') . ' RUB';
    }
}