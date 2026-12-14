<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@telkomlibrary.ac.id'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
                'role' => 'admin',
            ]
        );

        // Akun Mahasiswa
        User::updateOrCreate(
            ['email' => 'mahasiswa@telkomlibrary.ac.id'],
            [
                'name' => 'Rio Mahasiswa',
                'password' => Hash::make('mahasiswa123'),
                'email_verified_at' => now(),
                'role' => 'mahasiswa',
            ]
        );
    }
}