<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
{
    $users = [
        ['name' => 'Member User',  'email' => 'member@example.com',  'role' => 'member'],
        ['name' => 'Admin A',      'email' => 'admina@example.com',  'role' => 'admin'],
        ['name' => 'Admin B',      'email' => 'adminb@example.com',  'role' => 'admin'],
        ['name' => 'Admin C',      'email' => 'adminc@example.com',  'role' => 'admin'],
    ];

    foreach ($users as $user) {
        User::firstOrCreate(
            ['email' => $user['email']],
            [
                'name'     => $user['name'],
                'password' => Hash::make('password'),
                'role'     => $user['role'],
            ]
        );
    }
}
}