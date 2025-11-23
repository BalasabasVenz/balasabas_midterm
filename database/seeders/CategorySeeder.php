<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Appetizers', 'description' => 'Start your meal right'],
            ['name' => 'Main Course', 'description' => 'Hearty and filling'],
            ['name' => 'Desserts', 'description' => 'Sweet treats'],
            ['name' => 'Beverages', 'description' => 'Drinks and refreshments'],
            ['name' => 'Salads', 'description' => 'Fresh and healthy'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
