<?php

namespace Database\Seeders;

use App\Models\SystemRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemRole::create([
            'role_name' => 'Administrator',
            'description' => 'Full access to all system features and user management'
        ]);

        SystemRole::create([
            'role_name' => 'Manager',
            'description' => 'Can manage customers, leads, and staff reports'
        ]);

        SystemRole::create([
            'role_name' => 'Sales Executive',
            'description' => 'Can manage own leads and customer interactions'
        ]);

        SystemRole::create([
            'role_name' => 'Support Staff',
            'description' => 'Can log customer interactions and respond to inquiries'
        ]);

        SystemRole::create([
            'role_name' => 'Analyst',
            'description' => 'Can view reports and analyze customer data'
        ]);
    }
}
