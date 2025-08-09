<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image',
        'stock',
        'status',
        'is_active',
        'category_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'stock' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->whereHas('category', function ($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%');
        });
    }

    public function scopePriceRange($query, $maxPrice)
    {
        return $query->where('price', '<=', $maxPrice);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, ',', ' ') . ' €';
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/products/' . $this->image);
        }
        return 'https://via.placeholder.com/400x300/667eea/ffffff?text=' . urlencode($this->name);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'nouveau' => ['class' => 'nouveau', 'text' => 'Nouveau'],
            'tendance' => ['class' => 'tendance', 'text' => 'Tendance'],
            'promo' => ['class' => 'promo', 'text' => 'Promo'],
            'exclusif' => ['class' => 'exclusif', 'text' => 'Exclusif'],
            'sport' => ['class' => 'sport', 'text' => 'Sport'],
            'tech' => ['class' => 'tech', 'text' => 'Tech']
        ];

        return $badges[$this->status] ?? ['class' => 'nouveau', 'text' => 'Standard'];
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return ['class' => 'danger', 'text' => 'Rupture'];
        } elseif ($this->stock <= 5) {
            return ['class' => 'warning', 'text' => 'Stock faible'];
        }
        return ['class' => 'success', 'text' => 'En stock'];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
