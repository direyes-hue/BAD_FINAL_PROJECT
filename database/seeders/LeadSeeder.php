<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lead::create([
            'date' => now()->subDays(5)->format('Y-m-d'),
            'notes' => 'Initial contact made. Client interested in enterprise solutions.',
            'customer_id' => 1,
            'assigned_sr' => 'Alice Johnson',
            'category_id' => 1
        ]);

        Lead::create([
            'date' => now()->subDays(3)->format('Y-m-d'),
            'notes' => 'Follow-up call scheduled. Discussed pricing options.',
            'customer_id' => 2,
            'assigned_sr' => 'Bob Williams',
            'category_id' => 2
        ]);

        Lead::create([
            'date' => now()->subDays(2)->format('Y-m-d'),
            'notes' => 'Meeting confirmed for next week to review proposals.',
            'customer_id' => 3,
            'assigned_sr' => 'Alice Johnson',
            'category_id' => 3
        ]);

        Lead::create([
            'date' => now()->subDay()->format('Y-m-d'),
            'notes' => 'Contract sent. Awaiting client review and approval.',
            'customer_id' => 4,
            'assigned_sr' => 'Bob Williams',
            'category_id' => 1
        ]);

        Lead::create([
            'date' => now()->format('Y-m-d'),
            'notes' => 'New lead from referral. Initial discovery call pending.',
            'customer_id' => 5,
            'assigned_sr' => 'Alice Johnson',
            'category_id' => 4
        ]);

        Lead::create([
            'date' => now()->format('Y-m-d'),
            'notes' => 'Cold outreach. High potential enterprise client.',
            'customer_id' => 6,
            'assigned_sr' => 'Bob Williams',
            'category_id' => 5
        ]);
    }
}
