<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Account
        \App\Models\User::create([
            'nama' => 'admin',
            'kelas' => '-',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'password' => \Illuminate\Support\Facades\Hash::make('12345'),
        ]);

        // User Account
        \App\Models\User::create([
            'nama' => 'user',
            'kelas' => '-',
            'email' => 'user@gmail.com',
            'role' => 'user',
            'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
        ]);

        // Existing dummy users
        \App\Models\User::create([
            'nama' => 'Syahira',
            'kelas' => 'XI RPL 1',
            'email' => 'syahira@gmail.com',
            'role' => 'user',
            'password' => \Illuminate\Support\Facades\Hash::make('12345'),
        ]);

        \App\Models\User::create([
            'nama' => 'Bama',
            'kelas' => 'XI RPL 2',
            'email' => 'bama@gmail.com',
            'role' => 'user',
            'password' => \Illuminate\Support\Facades\Hash::make('12345'),
        ]);
    }
}
