<?php

namespace App\Services;

use App\Models\Category;
use App\Models\CommissionSetting;
use App\Models\PlatformSetting;
use App\Models\User;

class MarketplaceSettings
{
    public function get(string $key, mixed $default = null): mixed
    {
        return PlatformSetting::where('key', $key)->value('value') ?? $default;
    }

    public function commissionFor(?Category $category): array
    {
        $setting = CommissionSetting::where('is_active', true)->where(function ($query) use ($category) {
            $query->whereNull('category_id');
            if ($category) {
                $query->orWhere('category_id', $category->id);
            }
        })->orderByRaw('category_id IS NULL')->latest('id')->first();

        return ['type' => $setting?->type ?? 'percentage', 'rate' => (float) ($setting?->rate ?? config('marketplace.commission_rate', 10))];
    }

    public function minimumWithdrawalBalance(): float
    {
        $value = $this->get('minimum_withdrawal_balance', config('marketplace.minimum_withdrawal_balance', 100));

        return is_numeric($value) ? max(0, (float) $value) : (float) config('marketplace.minimum_withdrawal_balance', 100);
    }

    public function commissionAccount(): ?User
    {
        $configuredId = $this->get('commission_account_user_id');
        if ($configuredId) {
            $user = User::find((int) $configuredId);
            if ($user?->hasRole('admin')) {
                return $user;
            }
        }

        return User::role('admin')->orderBy('id')->first();
    }

    public function razorpay(): array
    {
        return ['key' => $this->get('razorpay_key', config('services.razorpay.key')), 'secret' => $this->get('razorpay_secret', config('services.razorpay.secret')), 'webhook_secret' => $this->get('razorpay_webhook_secret', config('services.razorpay.webhook_secret'))];
    }

    public function razorpayIsConfigured(): bool
    {
        $gateway = $this->razorpay();

        return (bool) ($gateway['key'] && $gateway['secret']);
    }
}
