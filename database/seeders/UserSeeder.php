<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::create([
            'username' => 'admin@gmail.com',
            'password' => Hash::make('password123'), 
            'role' => 'Admin',
        ]);

        User::create([
            'username' => 'operator@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Operator',
        ]);
    }
}
