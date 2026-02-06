<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'price',
        'sale_price',
        'stock',
        'description',
        'short_description',
        'long_description',
        'nutrition_description',
        'usage_description',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'image_url',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getHasDiscountAttribute(): bool
    {
        return $this->sale_price !== null
            && (float) $this->sale_price > 0
            && (float) $this->sale_price < (float) $this->price;
    }

    public function getFinalPriceAttribute(): float
    {
        return $this->has_discount ? (float) $this->sale_price : (float) $this->price;
    }

    public function getDisplayImageUrlAttribute(): ?string
    {
        if ($this->image_path) {
            return \Illuminate\Support\Facades\Storage::url($this->image_path);
        }

        if ($this->image_url) {
            return $this->image_url;
        }

        $firstGallery = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        return $firstGallery ? \Illuminate\Support\Facades\Storage::url($firstGallery->image_path) : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true);
    }

    public function getGalleryImagesAttribute(): array
    {
        $images = collect();

        if ($this->display_image_url) {
            $images->push($this->display_image_url);
        }

        foreach ($this->images as $image) {
            $images->push($image->url);
        }

        return $images->unique()->values()->all();
    }
}
