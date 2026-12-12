<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AclSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SuperAdminAclTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AclSeeder::class);
    }

    public function test_superadmin_can_adjust_admin_permissions_but_cannot_rename_it(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $adminRole = Role::findByName(User::ROLE_ADMIN);

        $this->actingAs($superAdmin)
            ->getJson(route('roles.show', $adminRole))
            ->assertOk()
            ->assertJsonPath('protected', false)
            ->assertJsonPath('protection_message', null);

        $response = $this->actingAs($superAdmin)->putJson(route('roles.update', $adminRole), [
            'name' => User::ROLE_ADMIN,
            'permissions' => ['role.view'],
        ]);

        $response->assertOk();
        $this->assertSame(['role.view'], $adminRole->fresh()->permissions->pluck('name')->all());
    }

    public function test_delegated_acl_user_cannot_edit_admin_role(): void
    {
        $managerRole = Role::create(['name' => 'gestor-acl', 'guard_name' => 'web']);
        $managerRole->syncPermissions(['role.view', 'role.edit']);
        $manager = User::factory()->create();
        $manager->assignRole($managerRole);
        $adminRole = Role::findByName(User::ROLE_ADMIN);

        $response = $this->actingAs($manager)->putJson(route('roles.update', $adminRole), [
            'name' => User::ROLE_ADMIN,
            'permissions' => ['role.view'],
        ]);

        $response
            ->assertForbidden()
            ->assertJsonPath('message', 'O papel do Admin é protegido e não pode ser editado aqui.');
    }

    public function test_superadmin_role_is_protected_even_for_superadmin(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $superAdminRole = Role::findByName(User::ROLE_SUPER_ADMIN);

        $this->actingAs($superAdmin)
            ->putJson(route('roles.update', $superAdminRole), [
                'name' => User::ROLE_SUPER_ADMIN,
                'permissions' => Permission::pluck('name')->all(),
            ])
            ->assertForbidden()
            ->assertJsonPath('message', 'O papel SuperAdmin é protegido e não pode ser editado aqui.');
    }

    public function test_non_admin_dashboard_redirects_to_structured_profile(): void
    {
        $role = Role::create(['name' => 'consulta', 'guard_name' => 'web']);
        $role->givePermissionTo('ativo.view');
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('profile.show'));

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Resumo de acessos')
            ->assertSee('Activo');
    }
}
