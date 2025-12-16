<?php

namespace Database\Seeders;

use App\Models\InteractionLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InteractionLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InteractionLog::create([
            'date' => now()->subDays(6)->format('Y-m-d'),
            'notes' => 'Phone call with Acme Corp. Discussed their current challenges.',
            'customer_id' => 1,
            'staff_id' => 2
        ]);

        InteractionLog::create([
            'date' => now()->subDays(4)->format('Y-m-d'),
            'notes' => 'Email sent with service proposal and pricing details.',
            'customer_id' => 2,
            'staff_id' => 3
        ]);

        InteractionLog::create([
            'date' => now()->subDays(3)->format('Y-m-d'),
            'notes' => 'Video conference with Global Industries. Very positive feedback.',
            'customer_id' => 3,
            'staff_id' => 2
        ]);

        InteractionLog::create([
            'date' => now()->subDays(1)->format('Y-m-d'),
            'notes' => 'Follow-up email sent. Waiting for client response on contract.',
            'customer_id' => 4,
            'staff_id' => 3
        ]);

        InteractionLog::create([
            'date' => now()->format('Y-m-d'),
            'notes' => 'Customer support ticket logged for Retail Express.',
            'customer_id' => 5,
            'staff_id' => 4
        ]);

        InteractionLog::create([
            'date' => now()->format('Y-m-d'),
            'notes' => 'Meeting notes documented for Manufacturing Plus review.',
            'customer_id' => 6,
            'staff_id' => 2
        ]);
    }
}
