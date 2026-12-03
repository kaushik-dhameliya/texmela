<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProfile extends Model
{
    protected $fillable = ['user_id', 'store_name', 'slug', 'bio', 'phone', 'avatar_path', 'status', 'review_note', 'approved_at', 'pan_number', 'gst_number', 'bank_account_name', 'bank_account_number', 'bank_ifsc', 'bank_name', 'kyc_status', 'profile_unlocked', 'unlock_requested_at'];

    protected $casts = ['approved_at' => 'datetime', 'unlock_requested_at' => 'datetime', 'profile_unlocked' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kycDocuments()
    {
        return $this->hasMany(KycDocument::class, 'vendor_id');
    }
}
