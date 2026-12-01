<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attribute extends Model
{
    use HasFactory, HasTranslations;

    /** Stored as {"uz": …, "ru": …, "en": …}; read back in the request's locale. */
    public array $translatable = ['name', 'unit'];

    protected $fillable = [
        'name',
        'slug',
        'unit'
    ];

    public function attributeValue(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function category(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }
}
