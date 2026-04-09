<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AclSeeder extends Seeder {
    public function run(): void
    {
        // Limpa cache do Spatie para garantir que as permissões novas são reconhecidas
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // =========================
        // PERMISSÕES (CRUD padrão)
        // =========================
        $modules = [
            // ACL
            'user',
            'role',
            'permission',
            // Património
            'ativo',
            'categoria',
            'subcategoria',
            'marca',
            'modelo',
            'polo',
            'area',
            'funcao',
            'marcarmodelo',
            // Processos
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
                $allPermissions[] = "{$module}.{$action}";
            }
        }

        // Cria permissões
        foreach ($allPermissions as $permName) {
            Permission::firstOrCreate([
                'name' => $permName,
                'guard_name' => 'web',
            ]);
        }

        // =========================
        // ROLES
        // =========================

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $funcRole = Role::firstOrCreate([
            'name' => 'funcionario',
            'guard_name' => 'web',
        ]);

        // Admin: tudo
        $adminRole->syncPermissions($allPermissions);

        // Funcionário: por padrão começa SEM permissões.
        // O Administrador deve atribuir permissões ao papel em Configurações → ACL → Papéis.

        $funcRole->syncPermissions([]);

        // =========================
        // USER ADMIN PADRÃO
        // =========================
        // (Só cria se ainda não existir - para não sobrepor o teu admin real).

        $admin = User::firstOrCreate(

            ['email' => 'admin@patrimonio.local'],

            [ 'name' => 'Administrador', 'password' => Hash::make('admin123'), 'status' => 'activo',
            ]
        );

        if (!$admin->hasRole('admin')) {
            $admin->syncRoles(['admin']);
        }

    }
}
