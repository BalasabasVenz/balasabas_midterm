<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Category;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Spring Rolls', 'description' => 'Crispy rolls with veggies', 'price' => 120.00, 'category_id' => Category::where('name', 'Appetizers')->first()?->id],
            ['name' => 'Grilled Chicken', 'description' => 'Juicy grilled chicken breast', 'price' => 250.00, 'category_id' => Category::where('name', 'Main Course')->first()?->id],
            ['name' => 'Chocolate Cake', 'description' => 'Rich chocolate dessert', 'price' => 150.00, 'category_id' => Category::where('name', 'Desserts')->first()?->id],
            ['name' => 'Iced Tea', 'description' => 'Refreshing cold tea', 'price' => 60.00, 'category_id' => Category::where('name', 'Beverages')->first()?->id],
            ['name' => 'Caesar Salad', 'description' => 'Classic salad with dressing', 'price' => 130.00, 'category_id' => Category::where('name', 'Salads')->first()?->id],
        ];
        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}
