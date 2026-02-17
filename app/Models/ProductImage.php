<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'is_main',
        'order_num',
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'order_num' => 'integer',
    ];

    // Связь с товаром
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    
    public function getImageUrlAttribute()
    {
        if (empty($this->image_path)) {
            
            return asset('images/no-image.jpg');
        }
        
        
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }
        
        
        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }
        
        if (str_starts_with($this->image_path, 'product_images/')) {
            return asset('storage/' . $this->image_path);
        }
        

        return asset('images/product/' . $this->image_path);
    }

    
    public function getFullPathAttribute()
    {
        if (empty($this->image_path)) {
            return null;
        }
        
       
        if (str_starts_with($this->image_path, 'images/')) {
            return public_path($this->image_path);
        }
        
       
        if (!str_contains($this->image_path, '/')) {
            return public_path('images/product/' . $this->image_path);
        }
        
        
        return storage_path('app/public/' . $this->image_path);
    }

   
    public function fileExists()
    {
        $path = $this->full_path;
        return $path && file_exists($path);
    }

  
    public function getFileSizeAttribute()
    {
        if ($this->fileExists()) {
            $size = filesize($this->full_path);
            
            if ($size < 1024) {
                return $size . ' Б';
            } elseif ($size < 1048576) {
                return round($size / 1024, 2) . ' КБ';
            } else {
                return round($size / 1048576, 2) . ' МБ';
            }
        }
        
        return '0 Б';
    }

    
    public function getFileExtensionAttribute()
    {
        if (empty($this->image_path)) {
            return null;
        }
        
        return pathinfo($this->image_path, PATHINFO_EXTENSION);
    }

   
    public function getFileNameAttribute()
    {
        if (empty($this->image_path)) {
            return null;
        }
        
        return pathinfo($this->image_path, PATHINFO_BASENAME);
    }

    
    public function getIsValidAttribute()
    {
        
        $extension = strtolower($this->file_extension);
        $validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($extension, $validExtensions)) {
            return false;
        }
        
       
        return $this->fileExists();
    }

 
    public static function getProductImages($productId)
    {
        $images = self::where('product_id', $productId)
            ->orderBy('is_main', 'desc')
            ->orderBy('order_num')
            ->get();
        
        return $images->map(function($image) {
            return $image->image_url;
        })->toArray();
    }


    public static function getMainImageUrl($productId)
    {
        $mainImage = self::where('product_id', $productId)
            ->where('is_main', 1)
            ->first();
        
        if ($mainImage) {
            return $mainImage->image_url;
        }
        
   
        $firstImage = self::where('product_id', $productId)
            ->orderBy('order_num')
            ->first();
        
        return $firstImage ? $firstImage->image_url : asset('images/no-image.jpg');
    }


    public function setAsMain()
    {

        self::where('product_id', $this->product_id)
            ->update(['is_main' => 0]);
        
        
        $this->is_main = 1;
        $this->save();
        
        return $this;
    }
}