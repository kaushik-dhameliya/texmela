<?php

namespace Tests\Feature;

use App\Mail\WithdrawalStatusMail;
use App\Models\User;
use App\Models\VendorProfile;
use App\Models\WithdrawalRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WithdrawalProcessingTest extends TestCase
{
    use RefreshDatabase;

    public function test_processing_status_is_saved_and_notifies_vendor(): void
    {
        Mail::fake();
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendor = User::factory()->create(['email' => 'payout@example.test']);
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Payout Studio', 'slug' => 'payout-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        $withdrawal = WithdrawalRequest::create(['vendor_id' => $vendor->id, 'amount' => 150, 'status' => 'pending']);

        $withdrawal->update(['status' => 'processing']);

        $this->assertSame('processing', $withdrawal->fresh()->status);
        Mail::assertSent(WithdrawalStatusMail::class, fn ($mail) => $mail->decision === 'processing' && $mail->withdrawal->id === $withdrawal->id);
    }
}
