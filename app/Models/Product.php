<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Konfigurasi ID String (VARCHAR)
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'category_id', 
        'name', 
        'slug', 
        'unit', 
        'purchase_price', 
        'selling_price', 
        'stock', 
        'is_available', 
        'image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}