<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentWebhookEvent extends Model
{
    protected $fillable = ['payment_transaction_id', 'event_id', 'event', 'payload', 'signature_verified', 'processed_at'];

    protected $casts = ['payload' => 'array', 'signature_verified' => 'boolean', 'processed_at' => 'datetime'];

    public function payment()
    {
        return $this->belongsTo(PaymentTransaction::class, 'payment_transaction_id');
    }
}
