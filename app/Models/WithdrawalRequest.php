<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WithdrawalRequest extends Model
{
    protected $fillable = ['vendor_id', 'amount', 'status', 'bank_snapshot', 'admin_note', 'processed_at'];

    protected $casts = ['amount' => 'decimal:2', 'processed_at' => 'datetime'];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
