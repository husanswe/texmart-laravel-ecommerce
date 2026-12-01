<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory, HasTranslations;

    /** Stored as {"uz": …, "ru": …, "en": …}; read back in the request's locale. */
    public array $translatable = ['name'];

    protected $fillable = [
        'product_id',
        'name',
        'price',
        'sku',
        'stock'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItem(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItem():HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
