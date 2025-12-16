<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Acme Corporation',
            'contact_info' => '(555) 123-4567',
            'address' => '123 Business Ave, New York, NY 10001',
            'status' => 'Active'
        ]);

        Customer::create([
            'name' => 'TechStart Inc',
            'contact_info' => '(555) 234-5678',
            'address' => '456 Innovation Blvd, San Francisco, CA 94105',
            'status' => 'Active'
        ]);

        Customer::create([
            'name' => 'Global Industries Ltd',
            'contact_info' => '(555) 345-6789',
            'address' => '789 Commerce St, Chicago, IL 60601',
            'status' => 'Pending'
        ]);

        Customer::create([
            'name' => 'Finance Solutions Group',
            'contact_info' => '(555) 456-7890',
            'address' => '321 Wall Street, Boston, MA 02101',
            'status' => 'Active'
        ]);

        Customer::create([
            'name' => 'Retail Express',
            'contact_info' => '(555) 567-8901',
            'address' => '654 Market Place, Atlanta, GA 30303',
            'status' => 'Inactive'
        ]);

        Customer::create([
            'name' => 'Manufacturing Plus',
            'contact_info' => '(555) 678-9012',
            'address' => '987 Factory Lane, Detroit, MI 48201',
            'status' => 'Active'
        ]);
    }
}
