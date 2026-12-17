<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'category',
        'quantity',
        'price',
        'discount_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'integer',
        'discount_price' => 'integer',
    ];

    public function effectivePrice(): int
    {
        if ($this->discount_price !== null && $this->discount_price > 0 && $this->discount_price < $this->price) {
            return (int) $this->discount_price;
        }

        return (int) $this->price;
    }

    public function hasDiscount(): bool
    {
        return $this->discount_price !== null && $this->discount_price > 0 && $this->discount_price < $this->price;
    }

    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category', 'category_name');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    public function scopeDiscounted($query)
    {
        return $query->whereNotNull('discount_price')->where('discount_price', '>', 0);
    }

    public function scopeSearch($query, $text)
    {
        $term = trim((string) $text);
        if ($term === '') {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'LIKE', "%{$term}%")
              ->orWhere('category', 'LIKE', "%{$term}%");
        });
    }
}
