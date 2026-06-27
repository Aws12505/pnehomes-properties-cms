<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    /** @use HasFactory<\Database\Factories\UnitFactory> */
    use HasFactory;

    protected $fillable = [
        'code', 'city', 'price', 'beds', 'baths', 'sqft', 'address',
        'available', 'image_url', 'images', 'listing_url', 'status',
        'description', 'sort_order',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'integer',
        'beds' => 'integer',
        'baths' => 'integer',
        'sqft' => 'integer',
        'sort_order' => 'integer',
    ];
}
