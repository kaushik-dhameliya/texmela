<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CommissionSetting;
use App\Services\MarketplaceSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_commission_overrides_default_rule(): void
    {
        $category = Category::create(['name' => 'Premium', 'slug' => 'premium', 'is_active' => true]);
        CommissionSetting::create(['name' => 'Default', 'rate' => 10, 'type' => 'percentage', 'is_active' => true]);
        CommissionSetting::create(['name' => 'Premium flat', 'rate' => 25, 'type' => 'flat', 'category_id' => $category->id, 'is_active' => true]);

        $rule = app(MarketplaceSettings::class)->commissionFor($category);

        $this->assertSame('flat', $rule['type']);
        $this->assertSame(25.0, $rule['rate']);
    }
}
