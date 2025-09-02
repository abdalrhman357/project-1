<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dish;

class DishsSeeder extends Seeder
{

    public function run(): void
    {
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Grilled Beef',
            'dish_description' => 'Charcoal-grilled beef with black pepper and premium grilled vegetables',
            'dish_price' => 32,
            'dish_photo' => '/folder_for_photos/dishes/c1d1.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Herb Lemon Chicken Breast',
            'dish_description' => 'Herb-marinated chicken with lemon juice, served with mashed potatoes',
            'dish_price' => 22,
            'dish_photo' => '/folder_for_photos/dishes/c1d2.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Spaghetti with Meat Sauce',
            'dish_description' => 'Spaghetti pasta with rich beef and Italian tomato sauce',
            'dish_price' => 18,
            'dish_photo' => '/folder_for_photos/dishes/c1d3.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Lasagna',
            'dish_description' => 'Layers of minced meat, pasta, béchamel sauce, and mozzarella cheese',
            'dish_price' => 20,
            'dish_photo' => '/folder_for_photos/dishes/c1d4.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Lamb Curry',
            'dish_description' => 'Tender lamb cooked in mildly spiced curry sauce served with rice.',
            'dish_price' => 24,
            'dish_photo' => '/folder_for_photos/dishes/c1d5.png',
            'dish_serves' => 1,
            'dish_discount_percentage' => 30,
        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Special Spiced Broasted Chicken',
            'dish_description' => 'Crispy fried chicken marinated with a special spice mix.',
            'dish_price' => 16,
            'dish_photo' => '/folder_for_photos/dishes/c1d6.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Beef Burger',
            'dish_description' => 'Beef burger with cheddar cheese, lettuce, and tomato',
            'dish_price' => 15,
            'dish_photo' => '/folder_for_photos/dishes/c1d7.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Grilled Salmon',
            'dish_description' => 'Grilled Norwegian salmon with lemon butter sauce',
            'dish_price' => 18,
            'dish_photo' => '/folder_for_photos/dishes/c1d8.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Oriental Chicken Fatteh',
            'dish_description' => 'Boiled chicken with toasted bread, yogurt, tahini, and pine nuts.',
            'dish_price' => 17,
            'dish_photo' => '/folder_for_photos/dishes/c1d9.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 1,
            'dish_name' => 'Grilled Lamb Kebabs',
            'dish_description' => 'Lamb kebab skewers grilled with tomato sauce and white rice',
            'dish_price' => 21,
            'dish_photo' => '/folder_for_photos/dishes/c1d10.png',
            'dish_serves' => 2,

        ]);


        //أطباق الصنف الثاني
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Grilled Grouper Fillet',
            'dish_description' => 'Fresh grouper grilled with lemon and olives',
            'dish_price' => 27,
            'dish_photo' => '/folder_for_photos/dishes/c2d1.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Dynamite Shrimp',
            'dish_description' => 'Crispy shrimp coated in spicy creamy sauce',
            'dish_price' => 18,
            'dish_photo' => '/folder_for_photos/dishes/c2d2.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Baked Calamari Casserole',
            'dish_description' => 'Tender calamari cooked with tomato and thyme sauce.',
            'dish_price' => 20,
            'dish_photo' => '/folder_for_photos/dishes/c2d3.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Butter Garlic Shrimp',
            'dish_description' => 'Sautéed shrimp with butter, garlic, and fresh parsley',
            'dish_price' => 22,
            'dish_photo' => '/folder_for_photos/dishes/c2d4.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Steamed Crab',
            'dish_description' => 'Fresh crab steamed with spicy butter sauce.',
            'dish_price' => 29,
            'dish_photo' => '/folder_for_photos/dishes/c2d5.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Creamy Seafood Soup',
            'dish_description' => 'A blend of shrimp, calamari, and fish in rich creamy soup',
            'dish_price' => 16,
            'dish_photo' => '/folder_for_photos/dishes/c2d6.png',
            'dish_serves' => 1,
            'sell_times' => 1
        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Sushi Mix',
            'dish_description' => 'A blend of shrimp, calamari, and fish in rich creamy soup',
            'dish_price' => 19,
            'dish_photo' => '/folder_for_photos/dishes/c2d7.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Seafood Pasta',
            'dish_description' => 'Pasta with white sauce, shrimp, calamari, and mussels',
            'dish_price' => 24,
            'dish_photo' => '/folder_for_photos/dishes/c2d8.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Baked Sea Bream',
            'dish_description' => 'Baked sea bream stuffed with herbs and lemon.',
            'dish_price' => 26,
            'dish_photo' => '/folder_for_photos/dishes/c2d9.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 2,
            'dish_name' => 'Fresh Oysters',
            'dish_description' => '6 pieces of fresh oysters served with lemon juice',
            'dish_price' => 21,
            'dish_photo' => '/folder_for_photos/dishes/c2d10.png',
            'dish_serves' => 1,

        ]);


        //أطباق الصنف الثالث
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Mozzarella Sticks',
            'dish_description' => 'Breaded and fried mozzarella cheese sticks served with marinara sauce',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c3d1.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Hummus with Tahini',
            'dish_description' => 'Smooth mashed chickpeas with tahini, olive oil, and pomegranate seeds',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c3d2.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Spring Rolls',
            'dish_description' => 'Fried rolls stuffed with vegetables or chicken',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c3d3.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Cheesy Potato Wedges',
            'dish_description' => 'Roasted potato wedges topped with melted cheddar cheese',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c3d4.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Tomato Bruschetta',
            'dish_description' => 'Toasted bread topped with marinated tomatoes, basil, and olive oil',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c3d5.png',
            'dish_serves' => 1,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Falafel',
            'dish_description' => 'Crispy falafel balls served with tahini sauce',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c3d6.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Fried Kibbeh',
            'dish_description' => 'Crispy bulgur and minced meat balls stuffed with savory fillings.',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c3d7.png',
            'dish_serves' => 2,

        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Mixed Sambousek Fingers',
            'dish_description' => 'Fried pastries stuffed with meat or cheese',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c3d8.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Salmon Tartare',
            'dish_description' => 'Chopped salmon marinated with lemon and coriander',
            'dish_price' => 14,
            'dish_photo' => '/folder_for_photos/dishes/c3d9.png',
            'dish_serves' => 1,
            'dish_discount_percentage' => 14,
        ]);
        Dish::create([
            'category_id' => 3,
            'dish_name' => 'Baba Ghanoush Salad',
            'dish_description' => 'Roasted mashed eggplant mixed with tahini and olive oil.',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c3d10.png',
            'dish_serves' => 2,
        ]);


        //أطباق الصنف الرابع
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Caesar Salad',
            'dish_description' => 'Romaine lettuce with Caesar dressing, grilled chicken slices, and Parmesan cheese',
            'dish_price' => 14,
            'dish_photo' => '/folder_for_photos/dishes/c4d1.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Mediterranean Quinoa Salad',
            'dish_description' => 'Quinoa with grilled vegetables, olive oil, and lemon juice.',
            'dish_price' => 13,
            'dish_photo' => '/folder_for_photos/dishes/c4d2.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Arugula and Pomegranate Salad',
            'dish_description' => 'Fresh arugula with pomegranate seeds and balsamic dressing',
            'dish_price' => 12,
            'dish_photo' => '/folder_for_photos/dishes/c4d3.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Tabbouleh',
            'dish_description' => 'Chopped parsley, bulgur, tomatoes, mint, and lemon juice.',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c4d4.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Greek Salad',
            'dish_description' => 'Cucumber, tomatoes, olives, and feta cheese with olive oil dressing',
            'dish_price' => 13,
            'dish_photo' => '/folder_for_photos/dishes/c4d5.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Smoked Salmon Salad',
            'dish_description' => 'Smoked salmon slices with lettuce, avocado, and lemon dressing',
            'dish_price' => 16,
            'dish_photo' => '/folder_for_photos/dishes/c4d6.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Avocado Chicken Salad',
            'dish_description' => 'Grilled chicken pieces with avocado slices and yogurt dressing.',
            'dish_price' => 15,
            'dish_photo' => '/folder_for_photos/dishes/c4d7.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Beetroot and Cheese Salad',
            'dish_description' => 'Roasted beetroot with goat cheese and walnuts.',
            'dish_price' => 14,
            'dish_photo' => '/folder_for_photos/dishes/c4d8.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Fattoush',
            'dish_description' => 'Fresh lettuce and vegetables with fried bread and pomegranate molasses dressing',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c4d9.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 4,
            'dish_name' => 'Spicy Potato Salad',
            'dish_description' => 'Fried potato cubes with light chili sauce',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c4d10.png',
            'dish_serves' => 1,
        ]);


        // أطباق الصنف الخامس
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Crispy Chicken Burger',
            'dish_description' => 'Crispy fried chicken with cheese, lettuce, and a secret sauce in fresh bread.',
            'dish_price' => 13,
            'dish_photo' => '/folder_for_photos/dishes/c5d1.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Beef Shawarma Sandwich',
            'dish_description' => 'Grilled beef slices wrapped with vegetables and tahini in thin bread',
            'dish_price' => 11,
            'dish_photo' => '/folder_for_photos/dishes/c5d2.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Shrimp Taco',
            'dish_description' => 'Soft taco stuffed with fried shrimp and spicy creamy sauce.',
            'dish_price' => 14,
            'dish_photo' => '/folder_for_photos/dishes/c5d3.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Mini Margherita Pizza',
            'dish_description' => 'Thin crust pizza with tomato sauce and fresh mozzarella cheese',
            'dish_price' => 12,
            'dish_photo' => '/folder_for_photos/dishes/c5d4.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Hot Dog',
            'dish_description' => 'Grilled sausage with mustard, ketchup, and pickles in a soft bun.',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c5d5.png',
            'dish_serves' => 1,
            'sell_times' => 2
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Mini Pepperoni Pizza',
            'dish_description' => 'Pizza loaded with pepperoni slices and melted cheese.',
            'dish_price' => 14,
            'dish_photo' => '/folder_for_photos/dishes/c5d6.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Cheesy Nachos',
            'dish_description' => 'Nacho chips topped with melted cheese and salsa sauce.',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c5d7.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Loaded Cheese and Meat Fries',
            'dish_description' => 'French fries topped with cheddar cheese and seasoned minced meat',
            'dish_price' => 12,
            'dish_photo' => '/folder_for_photos/dishes/c5d8.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Vegetarian Burger',
            'dish_description' => 'Burger made of vegetables and legumes with avocado sauce',
            'dish_price' => 14,
            'dish_photo' => '/folder_for_photos/dishes/c5d9.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 5,
            'dish_name' => 'Chicken Tortilla Wraps',
            'dish_description' => 'Grilled chicken pieces with fresh vegetables wrapped in soft tortilla',
            'dish_price' => 12,
            'dish_photo' => '/folder_for_photos/dishes/c5d10.png',
            'dish_serves' => 2,
            'dish_discount_percentage' => 20,
        ]);


        //أطباق الصنف السادس
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Fresh Orange Juice',
            'dish_description' => 'Fresh orange juice rich in vitamins',
            'dish_price' => 6,
            'dish_photo' => '/folder_for_photos/dishes/c6d1.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Mint Lemonade',
            'dish_description' => 'Refreshing lemon juice mixed with fresh mint leaves',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c6d2.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Strawberry Mojito',
            'dish_description' => 'Refreshing cocktail with strawberries, mint, and sparkling water',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c6d3.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Mango Smoothie',
            'dish_description' => 'Fresh mango blended with lightly sweetened yogurt.',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c6d4.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Chocolate Milkshake',
            'dish_description' => 'Iced chocolate-flavored drink topped with cream.',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c6d5.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Iced Latte',
            'dish_description' => 'Chilled latte coffee with a hint of vanilla',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c6d6.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Peach Iced Tea',
            'dish_description' => 'Black tea with a refreshing peach flavor.',
            'dish_price' => 6,
            'dish_photo' => '/folder_for_photos/dishes/c6d7.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Hot American Coffee',
            'dish_description' => 'High-quality pure black coffee',
            'dish_price' => 5,
            'dish_photo' => '/folder_for_photos/dishes/c6d8.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Fresh Pomegranate Juice',
            'dish_description' => 'Fresh pomegranate juice rich in antioxidants',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c6d9.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 6,
            'dish_name' => 'Coca-Cola',
            'dish_description' => 'Refreshing soft drink.',
            'dish_price' => 4,
            'dish_photo' => '/folder_for_photos/dishes/c6d10.png',
            'dish_serves' => 1,
        ]);


        //أطباق الصنف السابع
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Dark Chocolate Cake',
            'dish_description' => 'Moist and rich chocolate cake with warm chocolate sauce',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c7d1.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Tiramisu',
            'dish_description' => 'Layers of biscuit, coffee, and mascarpone cream.',
            'dish_price' => 11,
            'dish_photo' => '/folder_for_photos/dishes/c7d2.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Nutella Crepe',
            'dish_description' => 'Soft crepe filled with Nutella and topped with roasted hazelnuts',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c7d3.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Berry Cheesecake',
            'dish_description' => 'Crunchy biscuit base with cream cheese and berry topping',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c7d4.png',
            'dish_serves' => 2,
            'dish_discount_percentage' => 40,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Chocolate and Nuts Brownies',
            'dish_description' => 'Dense chocolate brownie squares with roasted nuts',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c7d5.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Saffron Mahalabia',
            'dish_description' => 'Soft milk pudding flavored with saffron and cardamom',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c7d6.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Vanilla Ice Cream',
            'dish_description' => 'Three scoops of vanilla ice cream with caramel sauce.',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c7d7.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Umm Ali (Traditional Dessert)',
            'dish_description' => 'Hot pastry layers with milk and nuts',
            'dish_price' => 9,
            'dish_photo' => '/folder_for_photos/dishes/c7d8.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Chocolate Soufflé',
            'dish_description' => 'Warm soufflé cake with a molten chocolate center.',
            'dish_price' => 11,
            'dish_photo' => '/folder_for_photos/dishes/c7d9.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 7,
            'dish_name' => 'Mini Pancakes with Fruits',
            'dish_description' => 'Small pancakes served with fresh fruit slices and honey',
            'dish_price' => 8,
            'dish_photo' => '/folder_for_photos/dishes/c7d10.png',
            'dish_serves' => 1,
        ]);


        // أطباق الصنف الثامن (منوعات)
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Soft paper tissues',
            'dish_description' => '5 pieces',
            'dish_price' => 0,
            'dish_photo' => '/folder_for_photos/dishes/c8d1.png',
            'dish_serves' => 1
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Water bottle',
            'dish_description' => '1 Liter',
            'dish_price' => 5,
            'dish_photo' => '/folder_for_photos/dishes/c8d2.png',
            'dish_serves' => 1
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'ketchup',
            'dish_description' => '100 g',
            'dish_price' => 4,
            'dish_photo' => '/folder_for_photos/dishes/c8d3.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Hot sauce',
            'dish_description' => '50 g',
            'dish_price' => 4,
            'dish_photo' => '/folder_for_photos/dishes/c8d4.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Mayonnaise',
            'dish_description' => '400 g',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c8d5.png',
            'dish_serves' => 1,
            'sell_times' => 5

        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Pomegranate molasses sauce',
            'dish_description' => '100 g',
            'dish_price' => 7,
            'dish_photo' => '/folder_for_photos/dishes/c8d6.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Pickled cucumber slices',
            'dish_description' => '250 g',
            'dish_price' => 5,
            'dish_photo' => '/folder_for_photos/dishes/c8d7.png',
            'dish_serves' => 2,
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Pickled hot pepper pieces',
            'dish_description' => '100 g',
            'dish_price' => 4,
            'dish_photo' => '/folder_for_photos/dishes/c8d8.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Tomato and cucumber slices',
            'dish_description' => '..',
            'dish_price' => 10,
            'dish_photo' => '/folder_for_photos/dishes/c8d9.png',
            'dish_serves' => 1,
        ]);
        Dish::create([
            'category_id' => 8,
            'dish_name' => 'Toothpicks',
            'dish_description' => '10 pieces',
            'dish_price' => 2,
            'dish_photo' => '/folder_for_photos/dishes/c8d10.png',
            'dish_serves' => 5,
        ]);

    }
}