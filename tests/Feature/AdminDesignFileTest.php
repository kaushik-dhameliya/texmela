<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Design;
use App\Models\DesignFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminDesignFileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'buyer', 'guard_name' => 'web']);
    }

    public function test_design_file_download_requires_admin_review_permission(): void
    {
        Storage::fake('private');
        $vendor = User::factory()->create();
        $vendor->assignRole('buyer');
        $category = Category::create(['name' => 'Files', 'slug' => 'files', 'is_active' => true]);
        $design = Design::create(['vendor_id' => $vendor->id, 'category_id' => $category->id, 'title' => 'File', 'slug' => 'file', 'description' => 'File', 'cover_image' => 'file.jpg', 'price' => 10, 'status' => 'approved']);
        $path = 'design-files/file.dst';
        Storage::disk('private')->put($path, 'machine data');
        $file = DesignFile::create(['design_id' => $design->id, 'format' => 'DST', 'original_name' => 'file.dst', 'file_path' => $path, 'file_size' => 12, 'is_active' => true]);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $permission = Permission::firstOrCreate(['name' => 'review designs', 'guard_name' => 'web']);
        $admin->givePermissionTo($permission);
        $buyer = User::factory()->create();
        $buyer->assignRole('buyer');
        $this->actingAs($buyer)->get('/admin/design-files/'.$file->id.'/download')->assertForbidden();
        $this->actingAs($admin)->get('/admin/design-files/'.$file->id.'/download')->assertOk();
        $staffRole = Role::create(['name' => 'file reviewer', 'guard_name' => 'web']);
        $staffRole->givePermissionTo($permission);
        $staff = User::factory()->create();
        $staff->assignRole($staffRole);
        $this->actingAs($staff)->get('/admin/design-files/'.$file->id.'/download')->assertOk();
    }
}
