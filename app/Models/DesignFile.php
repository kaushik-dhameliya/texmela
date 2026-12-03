<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignFile extends Model
{
    protected $fillable = ['design_id', 'format', 'original_name', 'file_path', 'file_size', 'checksum', 'is_active', 'review_status', 'review_note'];

    protected $casts = ['is_active' => 'boolean'];

    public function design()
    {
        return $this->belongsTo(Design::class);
    }
}
