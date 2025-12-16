<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Account::create([
            'username' => 'admin',
            'password_hash' => Hash::make('password123'),
            'role' => 1,
            'created_date' => now()->format('Y-m-d')
        ]);

        Account::create([
            'username' => 'john_manager',
            'password_hash' => Hash::make('password123'),
            'role' => 2,
            'created_date' => now()->format('Y-m-d')
        ]);

        Account::create([
            'username' => 'alice_sales',
            'password_hash' => Hash::make('password123'),
            'role' => 3,
            'created_date' => now()->format('Y-m-d')
        ]);

        Account::create([
            'username' => 'bob_sales',
            'password_hash' => Hash::make('password123'),
            'role' => 3,
            'created_date' => now()->format('Y-m-d')
        ]);

        Account::create([
            'username' => 'carol_support',
            'password_hash' => Hash::make('password123'),
            'role' => 4,
            'created_date' => now()->format('Y-m-d')
        ]);

        Account::create([
            'username' => 'david_analyst',
            'password_hash' => Hash::make('password123'),
            'role' => 5,
            'created_date' => now()->format('Y-m-d')
        ]);
    }
}
