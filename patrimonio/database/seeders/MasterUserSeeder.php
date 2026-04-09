<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class MasterUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'master@gmail.com'],
            
            [
                'name' => 'Master Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('Master123!'),
                'remember_token' => Str::random(10),
            ]
        );
    }
}
