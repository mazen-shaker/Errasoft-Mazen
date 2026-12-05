<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::Insert([
            ['name'=>'Tech','discreption'=>'this is tech category'],
            ['name'=>'sport','discreption'=>'this is sport category']
        ]);
    }
}
