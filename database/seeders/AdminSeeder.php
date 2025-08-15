<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'ADM-perps',
            'email' => 'admin@perpus.com',
            'password' => Hash::make('adm-perps'), // ganti password kalau mau
            'role' => 'admin', // pastikan field role ada di tabel users
        ]);
    }
}
