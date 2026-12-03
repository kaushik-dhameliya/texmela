<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['buyer_id', 'order_number', 'subtotal', 'commission_amount', 'total', 'currency', 'status', 'razorpay_order_id', 'razorpay_payment_id'];

    protected $casts = ['subtotal' => 'decimal:2', 'commission_amount' => 'decimal:2', 'total' => 'decimal:2'];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}
