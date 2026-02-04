<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    // 1. Admin
    \App\Models\User::create([
        'name' => 'Admin S-LAPOR',
        'email' => 'admin@gmail.com',
        'phone' => '6281254415643', // Nomor WA Admin
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    // 2. User Mahasiswa
    \App\Models\User::create([
        'name' => 'Hary',
        'email' => 'hary@gmail.com',
        'phone' => '6281254415643',
        'password' => bcrypt('password'),
        'role' => 'user',
    ]);

    // 3. TIGA TEKNISI (Nomor WA Dummy)
    \App\Models\User::create([
        'name' => 'Teknisi A ',
        'email' => 'tek1@gmail.com',
        'phone' => '6282111750903', // Ganti nomor asli nanti
        'password' => bcrypt('password'),
        'role' => 'teknisi',
    ]);

    \App\Models\User::create([
        'name' => 'Teknisi B ',
        'email' => 'tek2@gmail.com',
        'phone' => '6282156411292',
        'password' => bcrypt('password'),
        'role' => 'teknisi',
    ]);

    \App\Models\User::create([
        'name' => 'Teknisi C ',
        'email' => 'tek3@gmail.com',
        'phone' => '6281254415643',
        'password' => bcrypt('password'),
        'role' => 'teknisi',
    ]);
}
}