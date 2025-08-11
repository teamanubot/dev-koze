<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'penghuni_id',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'amount',
        'currency',
        'payment_method',
        'transaction_status',
        'transaction_time',
        'settlement_time',
        'expiry_time',
        'raw_response',
    ];

    public function penghuni()
    {
        return $this->belongsTo(\App\Models\Penghuni::class);
    }
}