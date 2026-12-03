<?php

namespace Tests\Feature;

use App\Models\PlatformSetting;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformMailSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_mail_settings_apply_to_laravel_mail_config(): void
    {
        foreach ([
            ['key' => 'mail_mailer', 'value' => 'smtp'],
            ['key' => 'mail_from_address', 'value' => 'no-reply@stitched.test'],
            ['key' => 'mail_smtp_encryption', 'value' => 'tls'],
        ] as $setting) {
            PlatformSetting::create($setting + ['group' => 'mail', 'is_public' => false]);
        }

        $method = new \ReflectionMethod(new AppServiceProvider(app()), 'applyPlatformMailSettings');
        $method->setAccessible(true);
        $method->invoke(new AppServiceProvider(app()));

        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('no-reply@stitched.test', config('mail.from.address'));
        $this->assertSame('tls', config('mail.mailers.smtp.scheme'));
    }
}
