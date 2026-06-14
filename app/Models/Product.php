<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'category_id',
        'price',
        'discount_price',
        'local_prices',
        'stock_qty',
        'description',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'local_prices' => 'array',
        'is_featured' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function product_images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primary_image()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function getLocalPrice($countryCode)
    {
        if (empty($this->local_prices) || !isset($this->local_prices[$countryCode])) {
            return $this->discount_price ?? $this->price;
        }

        $local = $this->local_prices[$countryCode];
        if (is_array($local)) {
            return $local['discount_price'] ?? $local['price'];
        }

        return $local;
    }

    public function getLocalOriginalPrice($countryCode)
    {
        if (empty($this->local_prices) || !isset($this->local_prices[$countryCode])) {
            return $this->price;
        }

        $local = $this->local_prices[$countryCode];
        if (is_array($local)) {
            return $local['price'];
        }

        return $local;
    }
}
