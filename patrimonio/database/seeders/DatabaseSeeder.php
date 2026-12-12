<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void {
        
        $this->call([
            AclSeeder::class,
            MasterUserSeeder::class,
            AdminUserSeeder::class,
            PatrimonioDemoSeeder::class,
        ]);

        $funcionario = User::firstOrCreate(
            ['email' => 'funcionario@patrimonio.local'],
            [
                'name' => 'Funcionário',
                'password' => Hash::make('func123'),
                'status' => 'activo',
            ]
        );

        $funcionario->syncRoles(['funcionario']);
    }
}
