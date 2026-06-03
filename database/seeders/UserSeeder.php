<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'apoteker',
            'email' => 'apoteker@example.com',
            'password' => bcrypt('apoteker123'),
            'role' => 'apoteker',
        ]);

        User::create([
            'name' => 'pelanggan',
            'email' => 'pelanggan@example.com',
            'password' => bcrypt('pelanggan123'),
            'role' => 'pelanggan',
        ]);
    }
}
