<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@nyu.edu',
            'password' => Hash::make('password'),
            'netid' => 'admin123',
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Supervisor
        User::create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@nyu.edu',
            'password' => Hash::make('password'),
            'netid' => 'sup123',
            'role' => 'supervisor',
            'status' => 'active',
        ]);

        // Staff
        User::create([
            'name' => 'Staff User',
            'email' => 'staff@nyu.edu',
            'password' => Hash::make('password'),
            'netid' => 'staff123',
            'role' => 'staff',
            'status' => 'active',
        ]);
    }
}
