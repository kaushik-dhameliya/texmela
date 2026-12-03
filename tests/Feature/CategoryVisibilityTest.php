<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CategoryVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_category_hides_design_and_blocks_checkout(): void
    {
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
        $vendor = User::factory()->create();
        $vendor->assignRole('vendor');
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Category Studio', 'slug' => 'category-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        $category = Category::create(['name' => 'Hidden Collection', 'slug' => 'hidden-collection', 'is_active' => false]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Hidden Design', 'slug' => 'hidden-design', 'description' => 'Hidden', 'cover_image' => 'hidden.jpg', 'price' => 100, 'status' => 'approved']);
        Storage::fake('private');
        Storage::disk('private')->put('design-files/hidden.dst', 'data');
        DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'hidden.dst', 'file_path' => 'design-files/hidden.dst', 'is_active' => true, 'review_status' => 'approved']);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');

        $this->get('/designs')->assertOk()->assertInertia(fn ($page) => $page->where('designs.data', fn ($data) => collect($data)->where('slug', 'hidden-design')->isEmpty()));
        $this->get('/designs/hidden-design')->assertNotFound();
        $this->actingAs($buyer)->post('/designs/hidden-design/checkout')->assertNotFound();
    }
}
