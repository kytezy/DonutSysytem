<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Classic', 'Premium', 'Filled', 'Seasonal', 'Box Sets'])->mapWithKeys(
            fn ($name) => [$name => Category::firstOrCreate(['name' => $name])]
        );

        $image = fn (string $file) => 'https://commons.wikimedia.org/wiki/Special:FilePath/'
            . rawurlencode(str_replace(' ', '_', $file))
            . '?width=900';

        $products = [
            ['Classic Glazed', 'Soft donut with sweet glaze.', 25.00, 'Classic', true, $image('Glazed-Donut.jpg')],
            ['Chocolate Sprinkles', 'Chocolate-coated donut with fun sprinkles.', 30.00, 'Premium', true, $image('Pastry-Donut-Frosted-Chocolate-and-Sprinkles.jpg')],
            ['Strawberry Filled', 'Filled with sweet strawberry jam.', 35.00, 'Filled', false, $image('Strawberry Donut.jpg')],
            ['Matcha Ring', 'Matcha glaze with a smooth earthy flavor.', 40.00, 'Premium', false, $image('Doughnut (8456801135).jpg')],
            ['Vanilla Cream', 'Light donut with rich vanilla cream filling.', 32.00, 'Filled', false, $image('Krispy Kreme Cream Filled Doughnuts (44634627932).jpg')],
            ['Caramel Glaze', 'Golden caramel glaze on a fluffy donut.', 33.00, 'Premium', false, $image('Doughnut (2645034536).jpg')],
            ['Blueberry Donut', 'Blueberry-inspired donut for fruity cravings.', 34.00, 'Seasonal', false, $image('Krispy Kreme Glazed Blueberry Cake Doughnut (41599341465).jpg')],
            ['Cookies & Cream', 'Crushed cookie topping with cream drizzle.', 38.00, 'Premium', true, $image('Krispy Kreme Cream Filled Doughnuts (44634627932).jpg')],
            ['Sugar Donut', 'Classic sugar-coated donut.', 20.00, 'Classic', false, $image('Dough-Donut-Cinnamon-Sugar.jpg')],
            ['Chocolate Filled', 'Donut filled with smooth chocolate cream.', 35.00, 'Filled', false, $image('Chocolate sour cream doughnut.jpg')],
            ['Ube Donut', 'Filipino ube-flavored donut.', 40.00, 'Seasonal', true, $image('Pink donut.jpg')],
            ['Mango Cream', 'Fresh mango cream in a soft donut shell.', 36.00, 'Filled', false, $image('Moo Deng mango donuts.jpg')],
            ['Boston Cream', 'Custard-filled donut with a glossy chocolate top.', 42.00, 'Filled', true, $image('DD-Boston-Cream-Donut.jpg')],
            ['Cinnamon Twist', 'Twisted donut dusted with cinnamon sugar.', 28.00, 'Classic', false, $image('Cinnamon twist.jpg')],
            ['Peanut Butter Crunch', 'Creamy peanut glaze with crunchy toppings.', 45.00, 'Premium', false, $image('Doughnut (8456801135).jpg')],
            ['Red Velvet Ring', 'Soft red velvet donut with cream cheese drizzle.', 44.00, 'Premium', true, $image('Pink donut.jpg')],
            ['Lemon Zest', 'Bright lemon glaze with a light citrus finish.', 37.00, 'Seasonal', false, $image('Doughnut (7791557624).jpg')],
            ['Coffee Crumble', 'Coffee glaze topped with buttery crumble.', 39.00, 'Premium', false, $image('Coffee and donut.jpg')],
            ['Assorted Half Dozen', 'Six mixed donuts selected from today\'s best flavors.', 190.00, 'Box Sets', true, $image('Variety of doughnuts.jpg')],
            ['Party Box 20pcs', 'Twenty assorted donuts prepared for sharing and celebrations.', 650.00, 'Box Sets', true, $image('Donuts.jpg')],
        ];

        foreach ($products as [$name, $description, $price, $category, $featured, $image]) {
            Product::updateOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'price' => $price,
                    'image' => $image,
                    'category_id' => $categories[$category]->id,
                    'is_featured' => $featured,
                ]
            );
        }
    }
}
