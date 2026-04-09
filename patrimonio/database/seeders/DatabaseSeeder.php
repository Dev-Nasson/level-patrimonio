<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {

    /**
     * Seed the application's database.
     */

    public function run(): void{

        // 1) ACL (roles/permissões + admin default)
        $this->call([
            AclSeeder::class,
            PatrimonioDemoSeeder::class,
        ]);

        // 2) Usuário Funcionário de exemplo (opcional)
        $func = User::firstOrCreate(
            ['email' => 'funcionario@patrimonio.local'],
            [ 'name' => 'Funcionário', 'password' => Hash::make('func123'),'status' => 'activo',]
        );

        if (!$func->hasRole('funcionario')) {
            $func->syncRoles(['funcionario']);
        }
    }
}
