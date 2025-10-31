<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menuItems = [
            ['name' => 'Classic Grilled Burger', 'price' => 69.00, 'category' => 'Grilled Burger'],
            ['name' => 'Double Grilled Burger', 'price' => 99.00, 'category' => 'Grilled Burger'],
            ['name' => 'Triple Patty Grilled Burger', 'price' => 129.00, 'category' => 'Grilled Burger'],
            ['name' => 'Aloha Grilled Burger', 'price' => 89.00, 'category' => 'Grilled Burger'],
            ['name' => 'Duo Cheese Burger', 'price' => 89.00, 'category' => 'Grilled Burger'],
            ['name' => 'BBQ Grilled Burger', 'price' => 79.00, 'category' => 'Grilled Burger'],
            ['name' => 'Spicy Grilled Burger', 'price' => 79.00, 'category' => 'Grilled Burger'],

            ['name' => 'Classic Chicken Burger', 'price' => 79.00, 'category' => 'Chicken Burger'],
            ['name' => 'Garlic Mayo Chicken Burger', 'price' => 89.00, 'category' => 'Chicken Burger'],
            ['name' => 'Double Cheese Chicken Burger', 'price' => 89.00, 'category' => 'Chicken Burger'],
            ['name' => 'Spicy/Buffalo Chicken Burger', 'price' => 89.00, 'category' => 'Chicken Burger'],

            ['name' => 'Cheesy Chicken Rice Meal', 'price' => 109.00, 'category' => 'Rice Meal'],
            ['name' => 'Buffalo Chicken Rice Meal', 'price' => 109.00, 'category' => 'Rice Meal'],
            ['name' => 'Garlic Mayo Rice Meal', 'price' => 109.00, 'category' => 'Rice Meal'],
            ['name' => 'Barbecue  Rice Meal', 'price' => 109.00, 'category' => 'Rice Meal'],
            ['name' => 'Pepper Gravy Pork', 'price' => 109.00, 'category' => 'Rice Meal'],
            ['name' => 'Buffalo Pork Rice Meal', 'price' => 109.00, 'category' => 'Rice Meal'],

            ['name' => 'Salisbury Steak', 'price' => 69.00, 'category' => 'Others'],
            ['name' => 'Double Decker Steak', 'price' => 109.00, 'category' => 'Others'],
            ['name' => 'Clubhouse', 'price' => 89.00, 'category' => 'Others'],
            ['name' => 'Hungarian Sandwich', 'price' => 79.00, 'category' => 'Others'],
            ['name' => 'Nachos Overload', 'price' => 99.00, 'category' => 'Others'],
            ['name' => 'French Fries Regular', 'price' => 49.00, 'category' => 'Others'],
            ['name' => 'French Fries Large', 'price' => 99.00, 'category' => 'Others'],
            ['name' => 'Snacks Platters', 'price' => 99.00, 'category' => 'Others'],

            ['name' => 'Juice 22oz', 'price' => 25.00, 'category' => 'Drinks'],
            ['name' => 'Juice 1L Pitcher', 'price' => 49.00, 'category' => 'Drinks'],
            ['name' => 'Coca-Cola', 'price' => 25.00, 'category' => 'Drinks'],
            ['name' => 'Pinoy Cola', 'price' => 20.00, 'category' => 'Drinks'],

            ['name' => 'Iced Coffee', 'price' => 59.00, 'category' => 'Coffee'],
            ['name' => 'Cappucino Coffee', 'price' => 69.00, 'category' => 'Coffee'],
            ['name' => 'Iced Caramel Macchiato', 'price' => 79.00, 'category' => 'Coffee'],
            ['name' => 'Spanish Latte', 'price' => 69.00, 'category' => 'Coffee'],
            ['name' => 'Insomnia Choco Latte', 'price' => 89.00, 'category' => 'Coffee'],

            ['name' => 'Strawberry Cocoa Milk', 'price' => 79.00, 'category' => 'Non-Coffee'],
            ['name' => 'Cheesecake Cocoa Milk', 'price' => 79.00, 'category' => 'Non-Coffee'],
            ['name' => 'Blueberry Cheesecake', 'price' => 89.00, 'category' => 'Non-Coffee'],
            ['name' => 'Strawberry Cheesecake', 'price' => 89.00, 'category' => 'Non-Coffee'],
            ['name' => 'Ovaltine Fresh Milk', 'price' => 69.00, 'category' => 'Non-Coffee'],
            ['name' => 'Matcha Strawberry Milk', 'price' => 79.00, 'category' => 'Non-Coffee'],
            ['name' => 'Brown Sugar Matcha', 'price' => 79.00, 'category' => 'Non-Coffee'],
            ['name' => 'Cocoa Caramel Milk', 'price' => 79.00, 'category' => 'Non-Coffee'],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }
    }
}
