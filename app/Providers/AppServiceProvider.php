<?php

namespace App\Providers;

use App\Mail\DesignFileReviewMail;
use App\Mail\DesignReviewMail;
use App\Mail\KycReviewMail;
use App\Mail\NewVendorRegistrationMail;
use App\Mail\VendorReviewMail;
use App\Mail\WithdrawalStatusMail;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\KycDocument;
use App\Models\PlatformSetting;
use App\Models\VendorProfile;
use App\Models\WithdrawalRequest;
use App\Services\WalletService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->applyPlatformMailSettings();
        Design::updated(function (Design $design) {
            $statusChanged = $design->wasChanged('status');
            $decision = $design->status;

            if ($decision === 'approved' && ! $design->approved_at) {
                $design->forceFill(['approved_at' => now()])->saveQuietly();
            } if ($statusChanged && in_array($decision, ['approved', 'rejected'], true)) {
                $design->loadMissing('vendor');
                if ($design->vendor?->email) {
                    Mail::to($design->vendor->email)->send(new DesignReviewMail($design, $decision));
                }
            }
        });
        DesignFile::updated(function (DesignFile $file) {
            if (! $file->wasChanged('review_status') || ! in_array($file->review_status, ['approved', 'rejected'], true)) {
                return;
            } $file->loadMissing('design.vendor');
            if ($file->design?->vendor?->email) {
                Mail::to($file->design->vendor->email)->send(new DesignFileReviewMail($file, $file->review_status));
            }
        });
        KycDocument::updated(function (KycDocument $document) {
            if (in_array($document->status, ['approved', 'rejected'], true) && ! $document->reviewed_at) {
                $document->forceFill(['reviewed_at' => now()])->saveQuietly();
            } if (! $document->wasChanged('status') || ! in_array($document->status, ['approved', 'rejected'], true)) {
                return;
            } $document->loadMissing('vendor.vendorProfile');
            $latestId = KycDocument::where('vendor_id', $document->vendor_id)->max('id');
            if ((int) $latestId === (int) $document->id && $document->vendor?->vendorProfile) {
                $document->vendor->vendorProfile->update([
                    'kyc_status' => $document->status,
                    'profile_unlocked' => false,
                    'unlock_requested_at' => null,
                ]);
            } if ($document->vendor?->email) {
                Mail::to($document->vendor->email)->send(new KycReviewMail($document, $document->status));
            }
        });
        WithdrawalRequest::updated(function (WithdrawalRequest $withdrawal) {
            if (! $withdrawal->wasChanged('status') || ! in_array($withdrawal->status, ['processing', 'paid', 'rejected'], true)) {
                return;
            } $withdrawal->loadMissing('vendor');
            if ($withdrawal->status === 'rejected' && $withdrawal->vendor) {
                $reference = 'withdrawal-'.$withdrawal->id.'-reversal';
                if (! $withdrawal->vendor->wallet?->transactions()->where('reference', $reference)->exists()) {
                    app(WalletService::class)->refund($withdrawal->vendor, (float) $withdrawal->amount, $reference, 'Withdrawal rejected; amount returned to wallet.');
                }
            } if ($withdrawal->vendor?->email) {
                Mail::to($withdrawal->vendor->email)->send(new WithdrawalStatusMail($withdrawal, $withdrawal->status));
            }
        });
        VendorProfile::created(function (VendorProfile $profile) {
            $profile->loadMissing('user');
            $adminAddress = config('mail.admin_address');

            if ($adminAddress && $profile->user) {
                Mail::to($adminAddress)->send(new NewVendorRegistrationMail($profile));
            }
        });
        VendorProfile::updated(function (VendorProfile $profile) {
            $statusChanged = $profile->wasChanged('status');
            $decision = $profile->status;

            if ($decision === 'approved' && ! $profile->approved_at) {
                $profile->forceFill(['approved_at' => now()])->saveQuietly();
            } if (! $statusChanged || ! in_array($decision, ['approved', 'rejected'], true)) {
                return;
            } $profile->loadMissing('user');
            if ($profile->user?->email) {
                Mail::to($profile->user->email)->send(new VendorReviewMail($profile, $decision));
            }
        });
    }

    private function applyPlatformMailSettings(): void
    {
        if (! Schema::hasTable('platform_settings')) {
            return;
        }
        $settings = PlatformSetting::whereIn('key', ['mail_mailer', 'mail_from_address', 'mail_from_name', 'mail_smtp_host', 'mail_smtp_port', 'mail_smtp_username', 'mail_smtp_password', 'mail_smtp_encryption'])->pluck('value', 'key');
        $map = ['mail_mailer' => 'mail.default', 'mail_from_address' => 'mail.from.address', 'mail_from_name' => 'mail.from.name', 'mail_smtp_host' => 'mail.mailers.smtp.host', 'mail_smtp_port' => 'mail.mailers.smtp.port', 'mail_smtp_username' => 'mail.mailers.smtp.username', 'mail_smtp_password' => 'mail.mailers.smtp.password', 'mail_smtp_encryption' => 'mail.mailers.smtp.scheme'];
        foreach ($map as $key => $configKey) {
            if ($settings->has($key) && $settings[$key] !== null && $settings[$key] !== '') {
                config([$configKey => $settings[$key]]);
            }
        }
    }
}
