<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Main Courses',
                'category_description' => 'Luxurious and diverse dishes offering complete meals that combine delicious taste with elegant presentation to suit all tastes',
                'category_photo' => '/folder_for_photos/categories/c1.jpg',
                'category_dishes_count' => 10
            ],
            [
                'category_name' => 'Seafood',
                'category_description' => 'A special seafood journey featuring a selection of the freshest fish and shellfish dishes prepared with creativity',
                'category_photo' => '/folder_for_photos/categories/c2.jpg',
                'category_dishes_count' => 10

            ],
            [
                'category_name' => 'Appetizers',
                'category_description' => 'Start your meal with captivating flavors through a creative selection of appetizers that combine global tastes with a modern touch',
                'category_photo' => '/folder_for_photos/categories/c3.jpg',
                'category_dishes_count' => 10

            ],
            [
                'category_name' => 'Salads',
                'category_description' => 'Innovative salads combining fresh ingredients and rich dressings, perfect for a flavorful side or main dish.',
                'category_photo' => '/folder_for_photos/categories/c4.jpg',
                'category_dishes_count' => 10
            ],
            [
                'category_name' => 'Fast Food',
                'category_description' => 'Delicious and fun options for fast food lovers, served with high quality and a modern touch, perfect for a quick and satisfying meal',
                'category_photo' => '/folder_for_photos/categories/c5.jpg',
                'category_dishes_count' => 10

            ],
            [
                'category_name' => 'Beverages',
                'category_description' => 'Refreshing and modern drinks to suit all tastes, combining natural juices, soft drinks, and creative ice-blended beverages',
                'category_photo' => '/folder_for_photos/categories/c6.jpg',
                'category_dishes_count' => 10

            ],
            [
                'category_name' => 'Desserts',
                'category_description' => 'A perfect ending to any meal with a rich dessert menu combining global classics and modern creations with delightful flavors',
                'category_photo' => '/folder_for_photos/categories/c7.jpg',
                'category_dishes_count' => 10
            ],
            [
                'category_name' => 'Variety',
                'category_description' => 'A variety of different services.',
                'category_photo' => '/folder_for_photos/categories/c7.jpg',
                'category_dishes_count' => 1
            ]
        ];
        foreach ($categories as $category)
            Category::create($category);

    }
}
