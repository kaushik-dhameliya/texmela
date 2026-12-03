<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KycDocument extends Model
{
    protected $fillable = ['vendor_id', 'document_type', 'document_number', 'file_path', 'status', 'review_note', 'reviewed_at'];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
