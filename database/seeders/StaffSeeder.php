<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Staff::create([
            'name' => 'John Smith',
            'role' => 'Manager',
            'email' => 'john.smith@company.com',
            'account_id' => 2
        ]);

        Staff::create([
            'name' => 'Alice Johnson',
            'role' => 'Sales Executive',
            'email' => 'alice.johnson@company.com',
            'account_id' => 3
        ]);

        Staff::create([
            'name' => 'Bob Williams',
            'role' => 'Sales Executive',
            'email' => 'bob.williams@company.com',
            'account_id' => 4
        ]);

        Staff::create([
            'name' => 'Carol Davis',
            'role' => 'Support Staff',
            'email' => 'carol.davis@company.com',
            'account_id' => 5
        ]);

        Staff::create([
            'name' => 'David Miller',
            'role' => 'Analyst',
            'email' => 'david.miller@company.com',
            'account_id' => 6
        ]);
    }
}
