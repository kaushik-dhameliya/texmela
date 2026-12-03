<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, CanResetPasswordContract
{
    use CanResetPassword, HasFactory, HasRoles, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'avatar_path'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyPermission(['manage users', 'manage vendors', 'review designs', 'manage orders', 'manage withdrawals', 'manage settings', 'manage commissions', 'manage roles']);
    }

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class, 'user_id');
    }

    public function designs()
    {
        return $this->hasMany(Design::class, 'vendor_id');
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'vendor_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function purchasedItems()
    {
        return $this->hasManyThrough(OrderItem::class, Order::class, 'buyer_id', 'order_id', 'id', 'id');
    }

    public function soldItems()
    {
        return $this->hasMany(OrderItem::class, 'vendor_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlistItems()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function withdrawalRequests()
    {
        return $this->hasMany(WithdrawalRequest::class, 'vendor_id');
    }

    public function kycDocuments()
    {
        return $this->hasMany(KycDocument::class, 'vendor_id');
    }
}
