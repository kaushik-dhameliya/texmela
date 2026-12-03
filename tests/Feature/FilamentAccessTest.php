<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FilamentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_permission_can_enter_admin_panel_without_manage_users(): void
    {
        $role = Role::create(['name' => 'orders manager', 'guard_name' => 'web']);
        $permission = Permission::create(['name' => 'manage orders', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $staff = User::factory()->create();
        $staff->assignRole($role);
        $this->actingAs($staff)->get('/admin')->assertOk();
    }

    public function test_user_without_admin_permission_cannot_enter_admin_panel(): void
    {
        $vendor = User::factory()->create();
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $vendor->assignRole('vendor');
        $this->actingAs($vendor)->get('/admin')->assertForbidden();
    }
}
