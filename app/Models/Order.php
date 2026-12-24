<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Konfigurasi ID String (VARCHAR)
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'cashier_id',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_method',
        'status',
        'void_status',
        'void_reason',
        'voided_at',
        'voided_by',
    ];

    protected function casts(): array
    {
        return [
            'voided_at' => 'datetime',
        ];
    }

    public function voidRequests()
    {
        return $this->hasMany(OrderVoidRequest::class, 'order_id');
    }

    public function latestVoidRequest()
    {
        return $this->hasOne(OrderVoidRequest::class, 'order_id')->latestOfMany();
    }

    public function voidedByUser()
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}