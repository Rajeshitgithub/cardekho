<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'vehicles';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'status',
        'slug',
        'body_type',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'description',
        'launch_year',
        'is_featured',
        'is_active',
        'image',
        'min_price',
        'max_price',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
        'launch_year' => 'integer',
        'min_price'   => 'decimal:2',
        'max_price'   => 'decimal:2',
    ];

    /**
     * Auto-generate slug from name
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vehicle) {
            if (empty($vehicle->slug)) {
                $vehicle->slug = Str::slug($vehicle->name);
            }
        });
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
