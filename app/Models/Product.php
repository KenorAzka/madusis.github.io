<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    // Konfigurasi ID String (VARCHAR)[cite: 8]
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'category_id',
        'name',
        'slug',
        'unit',
        'pack_size',
        'purchase_price',
        'selling_price',
        'stock',
        'loose_stock',
        'is_available',
        'image',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price'  => 'decimal:2',
        'pack_size'      => 'integer',
        'stock'          => 'integer',
        'loose_stock'    => 'integer',
        'is_available'   => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function defaultUnit(): HasOne
    {
        return $this->hasOne(ProductUnit::class)->where('is_default', true);
    }

    public function convertToBaseQty(?ProductUnit $unit, int $qty): int
    {
        $multiplier = max(1, (int) ($unit?->conversion_qty ?? 1));

        return max(0, $qty) * $multiplier;
    }
}