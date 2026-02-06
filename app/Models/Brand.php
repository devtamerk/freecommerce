<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'logo_url',
        'logo_path',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getDisplayLogoUrlAttribute(): ?string
    {
        if ($this->logo_path) {
            return \Illuminate\Support\Facades\Storage::url($this->logo_path);
        }

        return $this->logo_url;
    }
}
