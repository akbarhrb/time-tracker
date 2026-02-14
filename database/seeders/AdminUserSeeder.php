<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@demo.com', 'role' => 'Admin'],
            ['name' => 'Manager', 'email' => 'manager@demo.com', 'role' => 'Manager'],
            ['name' => 'Employee', 'email' => 'employee@demo.com', 'role' => 'Employee'],
            ['name' => 'Partner', 'email' => 'partner@demo.com', 'role' => 'Partner'],
            ['name' => 'Regional Partner', 'email' => 'regional@demo.com', 'role' => 'Regional-Partner'],
            ['name' => 'Admin Secretary', 'email' => 'secretary@demo.com', 'role' => 'Admin-Secretary'],
            ['name' => 'Admin Accounting', 'email' => 'accounting@demo.com', 'role' => 'Admin-Accounting'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('demo123'),
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
