<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder {

    public function run(): void {
        
        $admin = User::updateOrCreate(

            ['email' => 'admin@patrimonio.local'],
            [
                'name' => 'Administrador',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'status' => 'activo',
            ]
        );

        $admin->syncRoles([User::ROLE_ADMIN]);
    }
}
