<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Enterprise Solutions',
            'description' => 'Large-scale business solutions for enterprise clients'
        ]);

        Category::create([
            'name' => 'Cloud Services',
            'description' => 'Cloud infrastructure and hosting services'
        ]);

        Category::create([
            'name' => 'Consulting',
            'description' => 'Business consulting and strategy services'
        ]);

        Category::create([
            'name' => 'Support Services',
            'description' => 'Technical support and maintenance services'
        ]);

        Category::create([
            'name' => 'Training',
            'description' => 'Employee training and development programs'
        ]);
    }
}
