<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'article',
        'name',
        'description',
        'short_description',
        'price',
        'old_price',
        'sizes',
        'colors',
        'size_chart',
        'is_active',
        'is_new',
        'is_popular',
        'stock',
        'material',
        'care_instructions',
        'views',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_new' => 'boolean',
        'is_popular' => 'boolean',
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'stock' => 'integer',
        'views' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Переименовали с images на productImages
    public function productImages()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order_num');
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    public function getMainImageUrlAttribute()
    {
        if ($this->mainImage) {
            return $this->mainImage->image_url;
        }
        
        if (!empty($this->images)) {
            return asset($this->images);
        }
        
        return 'https://via.placeholder.com/400x500/eee/666?text=CHAOS';
    }

    public function getMainImagePathAttribute()
    {
        if ($this->mainImage) {
            return $this->mainImage->image_path;
        }
        
        return null;
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getIsFavoriteAttribute()
    {
        if (!auth()->check()) {
            return false;
        }
        
        return $this->favorites()->where('user_id', auth()->id())->exists();
    }

    public function getSizesArrayAttribute()
    {
        if (empty($this->sizes)) {
            return [];
        }
        
        return explode(',', $this->sizes);
    }

    public function getColorsArrayAttribute()
    {
        if (empty($this->colors)) {
            return [];
        }
        
        return explode(',', $this->colors);
    }

    public function getHasDiscountAttribute()
    {
        $oldPrice = $this->getAttribute('old_price');
        $price = $this->getAttribute('price');
        
        return !empty($oldPrice) && $oldPrice > 0 && $oldPrice > $price;
    }

    public function getDiscountPercentAttribute()
    {
        if (!$this->has_discount) {
            return 0;
        }
        
        $oldPrice = $this->getAttribute('old_price');
        $price = $this->getAttribute('price');
        
        return round((($oldPrice - $price) / $oldPrice) * 100);
    }

    public function getFormattedPriceAttribute()
    {
        $price = $this->getAttribute('price');
        return number_format($price, 0, '', ' ') . ' ₽';
    }

    public function getFormattedOldPriceAttribute()
    {
        $oldPrice = $this->getAttribute('old_price');
        
        if (!$oldPrice) {
            return null;
        }
        
        return number_format($oldPrice, 0, '', ' ') . ' ₽';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    public function scopeNew($query)
    {
        return $query->where('is_new', true);
    }

    public function scopeDiscounted($query)
    {
        return $query->whereNotNull('old_price')
                    ->where('old_price', '>', 0)
                    ->whereColumn('old_price', '>', 'price');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('article', 'like', "%{$search}%");
        });
    }
}