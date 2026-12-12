<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Perpus Gaskeun',
            'email' => 'admin@perpusgaskeun.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Bambang Pamungkas',
            'email' => 'user@perpusgaskeun.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}
