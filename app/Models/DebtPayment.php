<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DebtPayment extends Model
{
    use HasFactory;

    // Konfigurasi ID String (VARCHAR)
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'debt_id',
        'amount_paid',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = 'pay-' . Str::random(10);
            }
        });
    }

    public function debt()
    {
        return $this->belongsTo(Debt::class);
    }
}