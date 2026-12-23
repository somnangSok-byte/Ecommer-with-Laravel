<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'stock', 'image', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'price' => 'decimal:2'];

    public function category() { return $this->belongsTo(Category::class); }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
