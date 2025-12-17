<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun ADMIN
        User::create([
            'name' => 'Admin Hary',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Akun USER (Mahasiswa)
        User::create([
            'name' => 'Hary',
            'email' => 'hary@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }
}