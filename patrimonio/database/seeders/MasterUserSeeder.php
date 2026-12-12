<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@patrimonio.local'],
            [
                'name' => 'Super Administrador',
                'email_verified_at' => now(),
                'password' => Hash::make('SuperAdmin123!'),
                'status' => 'activo',
            ]
        );
        
        $superAdmin->syncRoles([User::ROLE_SUPER_ADMIN]);

    }
}
