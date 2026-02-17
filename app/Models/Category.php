<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'parent_id',
        'order',
        'type',
        'gender',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    
    public function products()
    {
        return $this->hasMany(Product::class)->where('is_active', true);
    }

    
    public function allProducts()
    {
        $categoryIds = $this->getAllChildrenIds();
        $categoryIds[] = $this->id;
        
        return Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true);
    }

    
    private function getAllChildrenIds()
    {
        $ids = [];
        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->getAllChildrenIds());
        }
        return $ids;
    }

    
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}