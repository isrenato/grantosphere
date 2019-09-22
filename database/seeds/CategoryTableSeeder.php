<?php

use App\Models\Category\Category;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    public function run(): void
    {
        factory(Category::class, 12)->create();
    }
}
