<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'image', 'cuisine_type', 
        'rating', 'review_count', 'delivery_time', 'delivery_fee', 
        'min_order', 'is_featured', 'promo', 'tags'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'rating' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'min_order' => 'decimal:2',
        'tags' => 'array',
    ];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
