<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Front End',
            'slug' => 'FE',
            'color' => 'bg-red-200',
        ]);

        Category::create([
            'name' => 'Back End',
            'slug' => 'BE',
            'color' => 'bg-green-200',
        ]);

        Category::create([
            'name' => 'FullStack',
            'slug' => 'full-stack',
            'color' => 'bg-blue-200',
        ]);
    }
}
