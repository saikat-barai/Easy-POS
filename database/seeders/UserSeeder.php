<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'  => 'Super Admin',
                'email' => null,
                'phone' => '01700000001',
                'image' => null,
                'role'  => 'super admin',
                'password' => 'password',
            ],
            [
                'name'  => 'Admin',
                'email' => null,
                'phone' => '01700000002',
                'image' => null,
                'role'  => 'admin',
                'password' => 'password',
            ],
            [
                'name'  => 'Staff User',
                'email' => null,
                'phone' => '01700000003',
                'image' => null,
                'role'  => 'stuff',
                'password' => 'password',
            ],
            [
                'name'  => 'Normal User',
                'email' => null,
                'phone' => '01700000004',
                'image' => null,
                'role'  => 'user',
                'password' => 'password',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
