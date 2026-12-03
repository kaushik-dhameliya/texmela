<?php

namespace Tests\Feature;

use App\Models\PlatformSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebhookSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unsigned_webhook_is_rejected_when_gateway_is_not_configured(): void
    {
        $this->postJson('/razorpay/webhook', ['event' => 'payment.captured'])->assertStatus(503);
    }

    public function test_invalid_signature_is_rejected_without_recording_an_event(): void
    {
        foreach ([
            ['key' => 'razorpay_key', 'value' => 'rzp_test_key'],
            ['key' => 'razorpay_secret', 'value' => 'gateway-test-secret'],
            ['key' => 'razorpay_webhook_secret', 'value' => 'webhook-test-secret'],
        ] as $setting) {
            PlatformSetting::create($setting + ['group' => 'payments', 'is_public' => false]);
        }

        $this->withHeaders([
            'X-Razorpay-Event-Id' => 'evt_invalid',
            'X-Razorpay-Signature' => 'invalid-signature',
        ])->postJson('/razorpay/webhook', ['event' => 'payment.captured'])->assertStatus(401);

        $this->assertDatabaseCount('payment_webhook_events', 0);
    }
}
