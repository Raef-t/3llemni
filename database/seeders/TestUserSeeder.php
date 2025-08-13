<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    \App\Models\User::create([
     'name' => 'Raef',
    'surname' => 'Aljame',
    'email' => 'raef@example.com',
    'phone' => '1234567890',
    'age' => 30,
    'avatar' => '',
    'identity_file' => '',
    'role' => 'student',
    'verified_at' => now(),
    'last_login_at' => now(),
    'referred_by' => null,
    'password' => Hash::make('password123'),
    ]);
    }
}
