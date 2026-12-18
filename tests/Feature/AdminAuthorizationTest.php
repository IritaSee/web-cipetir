<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    public function test_admin_can_login_with_username_and_only_access_permitted_modules(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin_berita',
            'email' => 'berita@cipetir-sukabumi.desa.id',
            'password' => 'secret123',
            'is_superadmin' => false,
        ]);

        $pagesPermission = Permission::query()->where('slug', 'pages')->firstOrFail();
        $admin->permissions()->attach($pagesPermission->id);

        $this->post(route('login.attempt'), [
            'email' => 'admin_berita',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get(route('admin.pages.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.finances.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_superadmin_can_access_all_modules_and_assign_permissions(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'username' => 'superadmin',
        ]);
        $admin = User::factory()->create([
            'username' => 'operator',
            'is_superadmin' => false,
        ]);

        $financePermission = Permission::query()->where('slug', 'finances')->firstOrFail();

        $this->actingAs($superadmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($superadmin)->get(route('admin.finances.index'))->assertOk();

        $this->actingAs($superadmin)->put(route('admin.users.permissions.update', $admin), [
            'permissions' => [$financePermission->id],
        ])->assertRedirect();

        $this->assertTrue($admin->fresh()->hasPermission('finances'));
        $this->actingAs($admin->fresh())->get(route('admin.finances.index'))->assertOk();
    }
}
