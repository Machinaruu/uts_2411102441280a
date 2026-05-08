<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'role' => 'mahasiswa'],
            ['name' => 'Siti Nur Aini', 'email' => 'siti@example.com', 'role' => 'mahasiswa'],
            ['name' => 'Ahmad Ridho', 'email' => 'ahmad@example.com', 'role' => 'mahasiswa'],
            ['name' => 'Dr. Wayan Wijaya', 'email' => 'wayan@example.com', 'role' => 'dosen'],
            ['name' => 'Prof. Rina Kusuma', 'email' => 'rina@example.com', 'role' => 'dosen'],
            ['name' => 'Admin Sistem', 'email' => 'admin@example.com', 'role' => 'admin'],
            ['name' => 'PT. Teknologi Indonesia', 'email' => 'teknologi@example.com', 'role' => 'mitra'],
            ['name' => 'CV. Inovasi Digital', 'email' => 'inovasi@example.com', 'role' => 'mitra'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'password' => Hash::make('password'),
            ]);
        }
    }
}
