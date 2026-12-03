<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'design_id', 'vendor_id', 'price', 'commission_amount', 'vendor_amount', 'download_file_ids'];

    protected $casts = ['price' => 'decimal:2', 'commission_amount' => 'decimal:2', 'vendor_amount' => 'decimal:2', 'download_file_ids' => 'array'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function design()
    {
        return $this->belongsTo(Design::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
