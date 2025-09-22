<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ticketin.com',
            'password' => Hash::make('password'), // 🔐 tu peux changer ce mot de passe
            'role' => 'admin',
        ]);
    }
}
