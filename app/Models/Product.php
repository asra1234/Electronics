<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'image',
        'price',
        'description',
        'is_active',
        'is_featured',
        'in_stock',
        'on_sale'
    ];
    protected $casts = [
        'image'=>'array',
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(catergory::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
    public function order_items(): HasMany
    {
        return $this->hasMany(orderItem::class);
    }
}
