<?php

namespace App\Models;

use App\Enums\MenuCategory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'is_available',
    ];

    protected $casts = [
        'category' => MenuCategory::class,
        'is_available' => 'boolean',
    ];
}
