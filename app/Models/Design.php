<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Design extends Model
{
    protected $fillable = ['vendor_id', 'category_id', 'title', 'design_code', 'slug', 'area', 'needle_count', 'supported_formats', 'description', 'details', 'price', 'compare_at_price', 'cover_image', 'gallery_images', 'status', 'review_note', 'downloads_count', 'views_count', 'approved_at'];

    protected $casts = ['price' => 'decimal:2', 'compare_at_price' => 'decimal:2', 'needle_count' => 'integer', 'supported_formats' => 'array', 'gallery_images' => 'array', 'approved_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (Design $design): void {
            if (blank($design->design_code)) {
                $design->design_code = self::generateDesignCode();
            }
        });

        static::updated(function (Design $design): void {
            if ($design->wasChanged('status') && $design->status === 'approved') {
                $design->fileHistory()
                    ->where('is_active', true)
                    ->where('review_status', 'pending')
                    ->update(['review_status' => 'approved', 'review_note' => null]);
            }
        });
    }

    private static function generateDesignCode(): string
    {
        do {
            $code = 'TXM-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (self::where('design_code', $code)->exists());

        return $code;
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function files()
    {
        return $this->hasMany(DesignFile::class)->where('is_active', true)->where('review_status', 'approved');
    }

    public function fileHistory()
    {
        return $this->hasMany(DesignFile::class)->latest();
    }

    public function activeFileHistory()
    {
        return $this->hasMany(DesignFile::class)->where('is_active', true)->latest();
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items');
    }
}
