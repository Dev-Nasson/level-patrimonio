<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AclSeeder extends Seeder
{
    public function run(): void {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $modules = [
            'user',
            'role',
            'permission',
            'ativo',
            'categoria',
            'subcategoria',
            'marca',
            'modelo',
            'polo',
            'area',
            'funcao',
            'marcarmodelo',
            'fornecedor',
            'compra',
            'movimentacao',
            'rentabilizacao',
            'racionalizacao',
            'programa',
            'historico',
            'relatorio',
        ];

        $actions = ['view', 'create', 'edit', 'delete'];
        $allPermissions = [];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $name = "{$module}.{$action}";
                $allPermissions[] = $name;
                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        }

        $superAdminRole = Role::firstOrCreate([
            'name' => User::ROLE_SUPER_ADMIN,
            'guard_name' => 'web',
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => User::ROLE_ADMIN,
            'guard_name' => 'web',
        ]);

        $funcionarioRole = Role::firstOrCreate([
            'name' => 'funcionario',
            'guard_name' => 'web',
        ]);

        // O SuperAdmin possui bypass no Gate. O Admin recebe tudo pelo ACL,
        // permitindo que o SuperAdmin ajuste o seu acesso quando necessário.
        $superAdminRole->syncPermissions($allPermissions);
        $adminRole->syncPermissions($allPermissions);
        $funcionarioRole->syncPermissions([]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
