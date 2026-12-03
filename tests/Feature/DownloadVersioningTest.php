<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DownloadVersioningTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_paid_buyer_can_only_download_the_snapshotted_file_version(): void
    {
        Storage::fake('private');
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $vendor = User::factory()->create();
        $category = Category::create(['name' => 'Versioning', 'slug' => 'versioning', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Versioned Design', 'slug' => 'versioned-design', 'description' => 'Test', 'cover_image' => 'versioned.jpg', 'price' => 50, 'status' => 'approved']);
        $oldFile = DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'old.dst', 'file_path' => 'versions/old.dst', 'is_active' => false, 'review_status' => 'approved']);
        $newFile = DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'new.dst', 'file_path' => 'versions/new.dst', 'is_active' => true, 'review_status' => 'pending']);
        $newFile->created_at = now()->addMinutes(5);
        $newFile->saveQuietly();
        Storage::disk('private')->put($oldFile->file_path, 'old data');
        Storage::disk('private')->put($newFile->file_path, 'new data');
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'VERSION-1', 'subtotal' => 50, 'commission_amount' => 5, 'total' => 50, 'status' => 'paid']);
        $order->items()->create(['design_id' => $design->id, 'vendor_id' => $vendor->id, 'price' => 50, 'commission_amount' => 5, 'vendor_amount' => 45, 'download_file_ids' => [$oldFile->id]]);

        $this->actingAs($buyer)->get('/downloads/'.$oldFile->id)->assertOk();
        $this->actingAs($buyer)->get('/downloads/'.$newFile->id)->assertForbidden();
    }

    #[Test]
    public function legacy_orders_only_allow_files_created_before_the_purchase(): void
    {
        Storage::fake('private');
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $vendor = User::factory()->create();
        $category = Category::create(['name' => 'Legacy Versions', 'slug' => 'legacy-versions', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'Legacy Design', 'slug' => 'legacy-design', 'description' => 'Test', 'cover_image' => 'legacy.jpg', 'price' => 50, 'status' => 'approved']);
        $oldFile = DesignFile::create(['design_id' => $design->id, 'format' => 'PES', 'original_name' => 'legacy-old.pes', 'file_path' => 'versions/legacy-old.pes', 'is_active' => true, 'review_status' => 'approved']);
        $order = Order::create(['buyer_id' => $buyer->id, 'order_number' => 'LEGACY-1', 'subtotal' => 50, 'commission_amount' => 5, 'total' => 50, 'status' => 'paid']);
        $order->items()->create(['design_id' => $design->id, 'vendor_id' => $vendor->id, 'price' => 50, 'commission_amount' => 5, 'vendor_amount' => 45]);
        $newFile = DesignFile::create(['design_id' => $design->id, 'format' => 'PES', 'original_name' => 'legacy-new.pes', 'file_path' => 'versions/legacy-new.pes', 'is_active' => true, 'review_status' => 'approved', 'created_at' => now()->addMinutes(5), 'updated_at' => now()->addMinutes(5)]);
        $newFile->created_at = now()->addMinutes(5);
        $newFile->saveQuietly();
        Storage::disk('private')->put($oldFile->file_path, 'old data');
        Storage::disk('private')->put($newFile->file_path, 'new data');

        $this->actingAs($buyer)->get('/downloads/'.$oldFile->id)->assertOk();
        $this->actingAs($buyer)->get('/downloads/'.$newFile->id)->assertForbidden();
    }
}
