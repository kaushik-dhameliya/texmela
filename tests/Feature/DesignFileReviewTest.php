<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignFileReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_design_with_unapproved_active_file_is_not_public(): void
    {
        $vendor = User::factory()->create();
        VendorProfile::create(['user_id' => $vendor->id, 'store_name' => 'Review Studio', 'slug' => 'review-file-studio', 'status' => 'approved', 'kyc_status' => 'approved']);
        $category = Category::create(['name' => 'Files', 'slug' => 'files', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Pending File Design', 'slug' => 'pending-file-design', 'description' => 'Review', 'cover_image' => 'cover.jpg', 'price' => 100, 'status' => 'approved']);
        $file = DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'pending.dst', 'file_path' => 'pending.dst', 'is_active' => true, 'review_status' => 'pending']);

        $this->get('/designs/'.$design->slug)->assertNotFound();
        $file->update(['review_status' => 'approved']);
        $this->get('/designs/'.$design->slug)->assertOk();
    }
}
