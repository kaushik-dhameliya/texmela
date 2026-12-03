<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = ['vendor_id', 'balance', 'lifetime_earnings', 'lifetime_withdrawn'];

    protected $casts = ['balance' => 'decimal:2', 'lifetime_earnings' => 'decimal:2', 'lifetime_withdrawn' => 'decimal:2'];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
